@extends('layouts.app')
@section('title', 'Kartu SPP Anak')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Kartu SPP & Pembayaran Anak</h4>
        <p class="text-muted mb-0">Lihat rincian biaya pendidikan, status pembayaran, dan upload bukti transfer.</p>
    </div>

    <div class="row g-3">
        @forelse ($students as $student)
            @php
                $commitment = $commitments->get($student->id);
                $arrears = 0;
                $pendingCount = 0;
                if ($commitment) {
                    $payments = $commitment->Payments;
                    $endOfMonth = now()->endOfMonth();
                    $dueItems = $payments->filter(function ($p) use ($endOfMonth) {
                        if ($p->category === 'monthly') {
                            return $p->period_date && $p->period_date->lte($endOfMonth);
                        }
                        return true;
                    });
                    $arrears = max(0, $dueItems->sum('amount_due') - $dueItems->where('status', 'approved')->sum('amount_paid'));
                    $pendingCount = $payments->where('status', 'pending')->count();
                }
            @endphp
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="fw-bold mb-1">{{ $student->full_name }}</h5>
                                <small class="text-muted">NISN: {{ $student->nisn ?? '-' }}</small>
                            </div>
                            @if ($pendingCount > 0)
                                <span class="badge bg-warning text-dark">{{ $pendingCount }} Menunggu ACC</span>
                            @endif
                        </div>

                        <div class="mt-3 mb-3">
                            <small class="text-muted d-block">Tunggakan s.d. Bulan Ini</small>
                            <h4 class="fw-bold {{ $arrears > 0 ? 'text-danger' : 'text-success' }} mb-0">
                                Rp {{ number_format($arrears, 0, ',', '.') }}
                            </h4>
                        </div>

                        <a href="{{ route('parent.spp.show', $student->id) }}" class="btn btn-primary w-100">
                            <i class="fa-solid fa-wallet me-1"></i> Lihat Kartu SPP & Upload Bukti TF
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center text-muted py-5">
                        Belum ada data santri yang terhubung dengan akun ini.
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
