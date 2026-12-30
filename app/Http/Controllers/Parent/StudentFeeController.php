<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentFeeCommitment;
use App\Models\StudentFeePayment;
use App\Models\StudentParent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentFeeController extends Controller
{
    public function index()
    {
        $parent = StudentParent::where('user_id', Auth::id())->with('students')->first();
        $students = $parent ? $parent->students : collect();
        $commitments = StudentFeeCommitment::with('Payments')
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        return view('roles.Parent.spp.index', compact('students', 'commitments'));
    }

    public function show(Student $student)
    {
        $this->authorizeStudent($student);

        $commitment = StudentFeeCommitment::where('student_id', $student->id)->first();
        $payments = StudentFeePayment::where('student_id', $student->id)
            ->orderBy('year_level')
            ->orderBy('period_date')
            ->orderBy('id')
            ->get();

        $annualPayments = $payments->whereIn('category', ['initial', 'reregistration']);
        $monthlyByYear = $payments->where('category', 'monthly')->groupBy('year_level');

        $endOfMonth = now()->endOfMonth();
        $dueItems = $payments->filter(function ($p) use ($endOfMonth) {
            if ($p->category === 'monthly') {
                return $p->period_date && $p->period_date->lte($endOfMonth);
            }
            return true;
        });
        $totalArrears = max(0, $dueItems->sum('amount_due') - $dueItems->where('status', 'approved')->sum('amount_paid'));

        return view('roles.Parent.spp.show', compact(
            'student',
            'commitment',
            'annualPayments',
            'monthlyByYear',
            'totalArrears'
        ));
    }

    public function uploadProof(Request $request, Student $student)
    {
        $this->authorizeStudent($student);

        $validated = $request->validate([
            'payment_id' => 'required|exists:student_fee_payments,id',
            'amount_paid' => 'required|numeric|min:1',
            'paid_at' => 'nullable|date',
            'proof_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'notes' => 'nullable|string|max:255',
        ]);

        $payment = StudentFeePayment::where('student_id', $student->id)
            ->findOrFail($validated['payment_id']);

        $proofPath = uploadFile($request->file('proof_file'), 'uploads/payment_proofs');

        $payment->update([
            'amount_paid' => $validated['amount_paid'],
            'paid_at' => $validated['paid_at'] ?? now()->toDateString(),
            'proof_file' => $proofPath,
            'source' => 'parent',
            'status' => 'pending',
            'approved_by' => null,
            'approved_at' => null,
            'notes' => $validated['notes'] ?? 'Menunggu konfirmasi admin',
        ]);

        return redirect()
            ->route('parent.spp.show', $student->id)
            ->with('success', 'Bukti transfer berhasil diupload dan sedang menunggu verifikasi Admin Keuangan.');
    }

    private function authorizeStudent(Student $student): void
    {
        $parent = StudentParent::where('user_id', Auth::id())->first();
        if (!$parent || !$parent->students()->where('students.id', $student->id)->exists()) {
            abort(403, 'Anda tidak memiliki akses ke data santri ini.');
        }
    }
}
