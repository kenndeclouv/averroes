@extends('layouts.app')
@section('title', 'Kartu SPP & Komitmen Biaya')

@section('page-script')
<script>
    $(document).ready(function() {
        $('#sppTable').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json'
            },
            columnDefs: [{
                orderable: false,
                targets: [6]
            }]
        });
    });
</script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kartu SPP & Komitmen Biaya</h4>
            <p class="text-muted mb-0">Kelola data komitmen awal, input pembayaran, verifikasi bukti transfer, dan cetak kartu SPP santri.</p>
        </div>
        @if ($pendingCount > 0)
            <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                <i class="fa-solid fa-clock me-1"></i> {{ $pendingCount }} Bukti TF Menunggu ACC
            </span>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Daftar Kartu SPP Santri</h5>
        </div>
        <div class="card-datatable table-responsive text-start text-nowrap">
            <table class="table table-bordered" id="sppTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Santri</th>
                        <th>NISN</th>
                        <th>Komitmen</th>
                        <th class="text-end">Terbayar</th>
                        <th class="text-end">Tunggakan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $i => $student)
                        @php
                            $commitment = $commitments->get($student->id);
                            $totalDueNow = 0;
                            $totalPaid = 0;
                            $pending = 0;
                            $arrears = 0;
                            if ($commitment) {
                                $payments = $commitment->Payments;
                                $endOfMonth = now()->endOfMonth();
                                $totalPaid = $payments->where('status', 'approved')->sum('amount_paid');
                                $pending = $payments->where('status', 'pending')->count();

                                $dueNowItems = $payments->filter(function ($p) use ($endOfMonth) {
                                    if ($p->category === 'monthly') {
                                        return $p->period_date && $p->period_date->lte($endOfMonth);
                                    }
                                    return true;
                                });
                                $totalDueNow = $dueNowItems->sum('amount_due');
                                $paidDueNow = $dueNowItems->where('status', 'approved')->sum('amount_paid');
                                $arrears = max(0, $totalDueNow - $paidDueNow);
                            }
                        @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $student->full_name }}</td>
                            <td>{{ $student->nisn ?? '-' }}</td>
                            <td>
                                @if ($commitment)
                                    <span class="badge bg-label-success">Sudah Diisi</span>
                                    @if ($pending > 0)
                                        <span class="badge bg-warning text-dark ms-1">{{ $pending }} Pending</span>
                                    @endif
                                @else
                                    <span class="badge bg-label-secondary">Belum Diisi</span>
                                @endif
                            </td>
                            <td class="text-end">Rp {{ number_format($totalPaid, 0, ',', '.') }}</td>
                            <td class="text-end {{ $arrears > 0 ? 'text-danger fw-semibold' : 'text-success' }}">
                                Rp {{ number_format($arrears, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('treasurer.spp.commitment', $student->id) }}"
                                       class="btn btn-sm btn-outline-primary" title="Input/Edit Komitmen">
                                        <i class="fa-solid fa-file-pen"></i>
                                    </a>
                                    @if ($commitment)
                                        <a href="{{ route('treasurer.spp.show', $student->id) }}"
                                           class="btn btn-sm btn-primary" title="Kelola Kartu & Pembayaran">
                                            <i class="fa-solid fa-wallet me-1"></i> Kelola
                                        </a>
                                        <a href="{{ route('treasurer.spp.print', $student->id) }}" target="_blank"
                                           class="btn btn-sm btn-secondary" title="Print Kartu SPP">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data santri.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
