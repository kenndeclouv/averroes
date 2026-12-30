<?php

namespace App\Http\Controllers\HeadMaster;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentFeeCommitment;
use App\Models\StudentFeePayment;

class HomeController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $endOfCurrentMonth = now()->endOfMonth();
        $currentMonthStart = now()->startOfMonth()->toDateString();

        // Penerimaan bulanan bulan berjalan: target vs realisasi (approved)
        $monthlyTarget = StudentFeeCommitment::sum('monthly_spp_fee')
            + StudentFeeCommitment::sum('laundry_fee');

        $monthlyRealized = StudentFeePayment::where('category', 'monthly')
            ->where('status', 'approved')
            ->whereDate('period_date', $currentMonthStart)
            ->sum('amount_paid');

        // Hitung tunggakan per santri hanya sampai bulan berjalan
        $commitments = StudentFeeCommitment::with(['Student', 'Payments'])->get();

        $totalArrears = 0;
        $debtors = [];

        foreach ($commitments as $commitment) {
            $student = $commitment->Student;
            if (!$student) {
                continue;
            }

            $dueItems = $commitment->Payments->filter(function ($p) use ($endOfCurrentMonth) {
                if ($p->category === 'monthly') {
                    return $p->period_date && $p->period_date->lte($endOfCurrentMonth);
                }
                return true;
            });

            $dueTotal = $dueItems->sum('amount_due');
            $paidTotal = $dueItems->where('status', 'approved')->sum('amount_paid');
            $arrears = max(0, $dueTotal - $paidTotal);

            $totalArrears += $arrears;

            if ($arrears > 0) {
                $unpaidMonths = $dueItems->filter(function ($p) {
                    if ($p->category !== 'monthly') {
                        return false;
                    }
                    $paid = $p->status === 'approved' ? (int) $p->amount_paid : 0;
                    return $paid < (int) $p->amount_due;
                })->count();

                $debtors[] = [
                    'student' => $student,
                    'arrears' => $arrears,
                    'unpaid_months' => $unpaidMonths,
                ];
            }
        }

        usort($debtors, fn($a, $b) => $b['arrears'] <=> $a['arrears']);
        $topDebtors = array_slice($debtors, 0, 10);

        return view('roles.HeadMaster.home.index', compact(
            'totalStudents',
            'monthlyTarget',
            'monthlyRealized',
            'totalArrears',
            'topDebtors'
        ));
    }
}
