@extends('layouts.app')
@section('title', 'Dashboard ' . (Auth::user()->active_role?->name ?? 'Kepala Sekolah'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Dashboard Kepala Sekolah</h4>
        <p class="text-muted mb-0">Ringkasan jumlah santri, penerimaan bulanan (target vs realisasi), dan tunggakan berjalan per {{ now()->translatedFormat('F Y') }}.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <small class="text-muted d-block mb-1">Jumlah Santri</small>
                    <h4 class="fw-bold mb-0">{{ number_format($totalStudents, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <small class="text-muted d-block mb-1">Target Penerimaan Bulan Ini</small>
                    <h4 class="fw-bold mb-0 text-primary">Rp {{ number_format($monthlyTarget, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <small class="text-muted d-block mb-1">Realisasi Bulan Ini</small>
                    <h4 class="fw-bold mb-0 text-success">Rp {{ number_format($monthlyRealized, 0, ',', '.') }}</h4>
                    <small class="text-muted">
                        {{ $monthlyTarget > 0 ? round(($monthlyRealized / $monthlyTarget) * 100, 1) : 0 }}% dari target
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <small class="text-muted d-block mb-1">Total Tunggakan (s.d. Bulan Ini)</small>
                    <h4 class="fw-bold mb-0 text-danger">Rp {{ number_format($totalArrears, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Daftar Santri Paling Menunggak</h5>
        </div>
        <div class="card-datatable table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Santri</th>
                        <th>NISN</th>
                        <th class="text-center">Bulan Menunggak</th>
                        <th class="text-end">Total Tunggakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($topDebtors as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $row['student']->full_name }}</td>
                            <td>{{ $row['student']->nisn ?? '-' }}</td>
                            <td class="text-center">{{ $row['unpaid_months'] }} bulan</td>
                            <td class="text-end text-danger fw-semibold">
                                Rp {{ number_format($row['arrears'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada tunggakan saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
