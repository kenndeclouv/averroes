<?php

namespace App\Http\Controllers\Treasurer;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentFeeCommitment;
use App\Models\StudentFeePayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentFeeController extends Controller
{
    public function index()
    {
        $students = Student::orderBy('full_name')->get();
        $commitments = StudentFeeCommitment::with('Payments')->get()->keyBy('student_id');

        $pendingCount = StudentFeePayment::where('status', 'pending')->count();

        return view('roles.Treasurer.spp.index', compact('students', 'commitments', 'pendingCount'));
    }

    public function editCommitment(Student $student)
    {
        $commitment = StudentFeeCommitment::where('student_id', $student->id)->first();
        return view('roles.Treasurer.spp.commitment', compact('student', 'commitment'));
    }

    public function saveCommitment(Request $request, Student $student)
    {
        $validated = $request->validate([
            'laundry_fee' => 'required|numeric|min:0',
            'initial_fee' => 'required|numeric|min:0',
            'monthly_spp_fee' => 'required|numeric|min:0',
            'reregistration_fee' => 'required|numeric|min:0',
            'start_period' => 'required|date',
            'total_years' => 'required|integer|min:1|max:6',
            'notes' => 'nullable|string',
        ]);

        $commitment = StudentFeeCommitment::updateOrCreate(
            ['student_id' => $student->id],
            $validated
        );

        $this->generateSchedule($student, $commitment);

        return redirect()
            ->route('treasurer.spp.show', $student->id)
            ->with('success', 'Data komitmen biaya pendidikan berhasil disimpan.');
    }

    public function show(Student $student)
    {
        $commitment = StudentFeeCommitment::where('student_id', $student->id)->first();
        if (!$commitment) {
            return redirect()
                ->route('treasurer.spp.commitment', $student->id)
                ->with('info', 'Silakan isi data komitmen biaya pendidikan terlebih dahulu.');
        }

        $payments = StudentFeePayment::where('student_id', $student->id)
            ->orderBy('year_level')
            ->orderBy('period_date')
            ->orderBy('id')
            ->get();

        $annualPayments = $payments->whereIn('category', ['initial', 'reregistration']);
        $monthlyByYear = $payments->where('category', 'monthly')->groupBy('year_level');
        $pendingPayments = $payments->where('status', 'pending');

        $summary = $this->calculateSummary($payments, $commitment);

        return view('roles.Treasurer.spp.show', compact(
            'student',
            'commitment',
            'annualPayments',
            'monthlyByYear',
            'pendingPayments',
            'summary'
        ));
    }

    public function storePayment(Request $request, Student $student)
    {
        $validated = $request->validate([
            'payment_id' => 'required|exists:student_fee_payments,id',
            'amount_paid' => 'required|numeric|min:0',
            'paid_at' => 'nullable|date',
            'notes' => 'nullable|string|max:255',
            'proof_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);

        $payment = StudentFeePayment::where('student_id', $student->id)
            ->findOrFail($validated['payment_id']);

        $data = [
            'amount_paid' => $validated['amount_paid'],
            'paid_at' => $validated['paid_at'] ?? now()->toDateString(),
            'notes' => $validated['notes'] ?? ($validated['amount_paid'] >= $payment->amount_due ? 'Lunas' : 'Belum Lunas'),
            'source' => 'admin',
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ];

        if ($request->hasFile('proof_file')) {
            $data['proof_file'] = uploadFile($request->file('proof_file'), 'uploads/payment_proofs');
        }

        $payment->update($data);

        return redirect()
            ->route('treasurer.spp.show', $student->id)
            ->with('success', 'Pembayaran berhasil disimpan (Otomatis ACC).');
    }

    public function approvePayment(StudentFeePayment $payment)
    {
        $payment->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Bukti transfer berhasil di-ACC.');
    }

    public function rejectPayment(StudentFeePayment $payment)
    {
        $payment->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Bukti transfer ditolak.');
    }

    public function printCard(Request $request, Student $student)
    {
        $commitment = StudentFeeCommitment::where('student_id', $student->id)->firstOrFail();

        $payments = StudentFeePayment::where('student_id', $student->id)
            ->orderBy('year_level')
            ->orderBy('period_date')
            ->orderBy('id')
            ->get();

        $selectedYears = $request->input('years');
        if (is_array($selectedYears) && count($selectedYears) > 0) {
            $selectedYears = array_map('intval', $selectedYears);
            $payments = $payments->filter(fn($p) => in_array((int) $p->year_level, $selectedYears, true));
        }

        $annualPayments = $payments->whereIn('category', ['initial', 'reregistration']);
        $monthlyByYear = $payments->where('category', 'monthly')->groupBy('year_level');
        $summary = $this->calculateSummary($payments, $commitment);
        $printedAt = now()->translatedFormat('d F Y H:i');

        return view('roles.Treasurer.spp.print', compact(
            'student',
            'commitment',
            'annualPayments',
            'monthlyByYear',
            'summary',
            'printedAt'
        ));
    }

    private function generateSchedule(Student $student, StudentFeeCommitment $commitment): void
    {
        $startDate = Carbon::parse($commitment->start_period)->startOfMonth();
        $totalMonthly = (int) $commitment->monthly_spp_fee + (int) $commitment->laundry_fee;

        // Biaya Awal Masuk
        $initial = StudentFeePayment::firstOrNew([
            'student_id' => $student->id,
            'commitment_id' => $commitment->id,
            'category' => 'initial',
            'year_level' => 1,
        ]);
        $initial->label = 'Biaya Awal Masuk';
        $initial->amount_due = $commitment->initial_fee;
        if (!$initial->exists) {
            $initial->amount_paid = 0;
            $initial->source = 'admin';
            $initial->status = 'approved';
            $initial->notes = 'Belum Lunas';
        }
        $initial->save();

        // Daftar Ulang & SPP Bulanan per Tahun/Kelas
        for ($year = 1; $year <= $commitment->total_years; $year++) {
            if ($year > 1 && $commitment->reregistration_fee > 0) {
                $rereg = StudentFeePayment::firstOrNew([
                    'student_id' => $student->id,
                    'commitment_id' => $commitment->id,
                    'category' => 'reregistration',
                    'year_level' => $year,
                ]);
                $rereg->label = 'Daftar Ulang Kelas ' . $year;
                $rereg->amount_due = $commitment->reregistration_fee;
                if (!$rereg->exists) {
                    $rereg->amount_paid = 0;
                    $rereg->source = 'admin';
                    $rereg->status = 'approved';
                    $rereg->notes = 'Belum Lunas';
                }
                $rereg->save();
            }

            for ($m = 0; $m < 12; $m++) {
                $periodDate = $startDate->copy()->addMonths(($year - 1) * 12 + $m);
                $monthly = StudentFeePayment::firstOrNew([
                    'student_id' => $student->id,
                    'commitment_id' => $commitment->id,
                    'category' => 'monthly',
                    'year_level' => $year,
                    'period_date' => $periodDate->toDateString(),
                ]);
                $monthly->label = 'Bulan ' . $periodDate->translatedFormat('F Y');
                $monthly->amount_due = $totalMonthly;
                if (!$monthly->exists) {
                    $monthly->amount_paid = 0;
                    $monthly->source = 'admin';
                    $monthly->status = 'approved';
                    $monthly->notes = 'Belum Lunas';
                }
                $monthly->save();
            }
        }
    }

    private function calculateSummary($payments, StudentFeeCommitment $commitment): array
    {
        $approved = $payments->where('status', 'approved');
        $endOfCurrentMonth = now()->endOfMonth();

        $initialDue = $payments->where('category', 'initial')->sum('amount_due');
        $initialPaid = $approved->where('category', 'initial')->sum('amount_paid');
        $initialArrears = max(0, $initialDue - $initialPaid);

        $reregItems = $payments->where('category', 'reregistration');
        $reregDue = $reregItems->sum('amount_due');
        $reregPaid = $approved->where('category', 'reregistration')->sum('amount_paid');
        $reregArrears = max(0, $reregDue - $reregPaid);

        $monthlyItems = $payments->where('category', 'monthly');
        $dueMonthlyItems = $monthlyItems->filter(function ($item) use ($endOfCurrentMonth) {
            return $item->period_date && $item->period_date->lte($endOfCurrentMonth);
        });

        $monthlyDue = $dueMonthlyItems->sum('amount_due');
        $monthlyPaid = $dueMonthlyItems->where('status', 'approved')->sum('amount_paid');
        $monthlyArrears = max(0, $monthlyDue - $monthlyPaid);
        $monthlyUnpaidCount = $dueMonthlyItems->filter(function ($item) {
            $paid = $item->status === 'approved' ? (int) $item->amount_paid : 0;
            return $paid < (int) $item->amount_due;
        })->count();

        return [
            'initial_arrears' => $initialArrears,
            'rereg_arrears' => $reregArrears,
            'monthly_arrears' => $monthlyArrears,
            'monthly_unpaid_count' => $monthlyUnpaidCount,
            'total_monthly_rate' => (int) $commitment->monthly_spp_fee + (int) $commitment->laundry_fee,
            'total_due' => $initialDue + $reregDue + $monthlyDue,
            'total_paid' => $initialPaid + $reregPaid + $approved->where('category', 'monthly')->sum('amount_paid'),
            'total_arrears' => $initialArrears + $reregArrears + $monthlyArrears,
        ];
    }
}
