@extends('layouts.app')
@section('title', 'Kartu SPP - ' . $student->full_name)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kartu Administrasi Keuangan Santri</h4>
            <p class="text-muted mb-0">
                <strong>{{ $student->full_name }}</strong> &middot; NISN: {{ $student->nisn ?? '-' }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('treasurer.spp.index') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Daftar
            </a>
            <a href="{{ route('treasurer.spp.commitment', $student->id) }}" class="btn btn-outline-primary">
                <i class="fa-solid fa-file-pen me-1"></i> Edit Komitmen
            </a>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#printModal">
                <i class="fa-solid fa-print me-1"></i> Print Kartu SPP
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Ringkasan Komitmen --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <small class="text-muted d-block">Laundry / Bulan</small>
                    <h5 class="fw-bold mb-0">Rp {{ number_format($commitment->laundry_fee, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <small class="text-muted d-block">Biaya Awal Masuk</small>
                    <h5 class="fw-bold mb-0">Rp {{ number_format($commitment->initial_fee, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <small class="text-muted d-block">SPP & Uang Makan / Bulan</small>
                    <h5 class="fw-bold mb-0">Rp {{ number_format($commitment->monthly_spp_fee, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <small class="text-muted d-block">Daftar Ulang / Tahun</small>
                    <h5 class="fw-bold mb-0">Rp {{ number_format($commitment->reregistration_fee, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
    </div>

    {{-- Bukti TF Menunggu Approval --}}
    @if ($pendingPayments->count() > 0)
        <div class="card border-warning mb-4">
            <div class="card-header bg-warning text-dark fw-bold">
                <i class="fa-solid fa-clock me-1"></i> Bukti Transfer Menunggu Persetujuan ({{ $pendingPayments->count() }})
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tagihan</th>
                            <th class="text-end">Nominal</th>
                            <th>Tanggal</th>
                            <th>Bukti</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendingPayments as $p)
                            <tr>
                                <td class="fw-semibold">{{ $p->label }}</td>
                                <td class="text-end">Rp {{ number_format($p->amount_paid, 0, ',', '.') }}</td>
                                <td>{{ optional($p->paid_at)->format('d/m/Y') ?? '-' }}</td>
                                <td>
                                    @if ($p->proof_url)
                                        <a href="{{ $p->proof_url }}" target="_blank" class="btn btn-sm btn-outline-info">Lihat Bukti</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('treasurer.spp.payment.approve', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fa-solid fa-check"></i> ACC
                                        </button>
                                    </form>
                                    <form action="{{ route('treasurer.spp.payment.reject', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fa-solid fa-xmark"></i> Tolak
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- A. Biaya Tahunan --}}
    <div class="card mb-4">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-0">A. Biaya Tahunan</h5>
        </div>
        <div class="card-datatable table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pembayaran</th>
                        <th class="text-end">Tagihan</th>
                        <th class="text-end">Pembayaran</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-end">Sisa</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($annualPayments as $idx => $item)
                        @php
                            $paid = $item->status === 'approved' ? (int) $item->amount_paid : 0;
                            $sisa = max(0, (int) $item->amount_due - $paid);
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $item->label }}</td>
                            <td class="text-end">Rp {{ number_format($item->amount_due, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($paid, 0, ',', '.') }}</td>
                            <td class="text-center">{{ optional($item->paid_at)->format('d/m/Y') ?? '-' }}</td>
                            <td class="text-end {{ $sisa > 0 ? 'text-danger fw-semibold' : 'text-success' }}">
                                Rp {{ number_format($sisa, 0, ',', '.') }}
                            </td>
                            <td>
                                {{ $item->notes ?? ($sisa == 0 ? 'Lunas' : 'Belum Lunas') }}
                                @if ($item->proof_url)
                                    <a href="{{ $item->proof_url }}" target="_blank" class="ms-1 small">(Bukti)</a>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-primary btn-pay"
                                        data-id="{{ $item->id }}"
                                        data-label="{{ $item->label }}"
                                        data-due="{{ $item->amount_due }}"
                                        data-paid="{{ $item->amount_paid }}"
                                        data-date="{{ optional($item->paid_at)->format('Y-m-d') ?? now()->format('Y-m-d') }}"
                                        data-notes="{{ $item->notes }}">
                                    <i class="fa-solid fa-pen"></i> Input
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- B. Biaya Bulanan --}}
    @foreach ($monthlyByYear as $year => $items)
        @php
            $yearPaid = $items->where('status', 'approved')->sum('amount_paid');
            $yearDue = $items->sum('amount_due');
            $yearSisa = max(0, $yearDue - $yearPaid);
        @endphp
        <div class="card mb-4">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Biaya Bulanan Kelas {{ $year }}</h5>
                <span class="text-muted small">Tarif/bln: Rp {{ number_format($summary['total_monthly_rate'], 0, ',', '.') }}</span>
            </div>
            <div class="card-datatable table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pembayaran</th>
                            <th class="text-end">Pembayaran</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-end">Sisa</th>
                            <th>Keterangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            @php
                                $paid = $item->status === 'approved' ? (int) $item->amount_paid : 0;
                                $sisa = max(0, (int) $item->amount_due - $paid);
                            @endphp
                            <tr class="{{ $sisa > 0 ? 'table-warning' : '' }}">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->label }}</td>
                                <td class="text-end">{{ $paid > 0 ? 'Rp ' . number_format($paid, 0, ',', '.') : '-' }}</td>
                                <td class="text-center">{{ optional($item->paid_at)->format('d/m/Y') ?? '-' }}</td>
                                <td class="text-end {{ $sisa > 0 ? 'text-danger fw-semibold' : 'text-success' }}">
                                    {{ $sisa > 0 ? 'Rp ' . number_format($sisa, 0, ',', '.') : '-' }}
                                </td>
                                <td>
                                    {{ $item->notes ?? ($sisa == 0 ? 'Lunas' : 'Belum Lunas') }}
                                    @if ($item->proof_url)
                                        <a href="{{ $item->proof_url }}" target="_blank" class="ms-1 small">(Bukti)</a>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-primary btn-pay"
                                            data-id="{{ $item->id }}"
                                            data-label="{{ $item->label }}"
                                            data-due="{{ $item->amount_due }}"
                                            data-paid="{{ $item->amount_paid > 0 ? $item->amount_paid : $item->amount_due }}"
                                            data-date="{{ optional($item->paid_at)->format('Y-m-d') ?? now()->format('Y-m-d') }}"
                                            data-notes="{{ $item->notes }}">
                                        <i class="fa-solid fa-pen"></i> Input
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        <tr class="table-secondary fw-bold">
                            <td colspan="2">Total</td>
                            <td class="text-end">Rp {{ number_format($yearPaid, 0, ',', '.') }}</td>
                            <td></td>
                            <td class="text-end text-danger">Rp {{ number_format($yearSisa, 0, ',', '.') }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

    {{-- Ringkasan Tunggakan --}}
    <div class="card border-danger">
        <div class="card-header bg-danger text-white fw-bold">Komitmen Yang Belum Dibayarkan</div>
        <div class="card-body">
            <table class="table table-sm mb-0">
                <tr>
                    <td>Tunggakan Biaya Awal Masuk</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($summary['initial_arrears'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Tunggakan SPP (Uang Makan) & Laundry ({{ $summary['monthly_unpaid_count'] }} x Rp {{ number_format($summary['total_monthly_rate'], 0, ',', '.') }})</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($summary['monthly_arrears'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Tunggakan Daftar Ulang</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($summary['rereg_arrears'], 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light fs-5 fw-bold">
                    <td>Total Tunggakan</td>
                    <td class="text-end text-danger">Rp {{ number_format($summary['total_arrears'], 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>

{{-- Modal Print Custom Kartu SPP --}}
<div class="modal fade" id="printModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" action="{{ route('treasurer.spp.print', $student->id) }}" method="GET" target="_blank">
            <div class="modal-header">
                <h5 class="modal-title">Print Kartu SPP — Pilih Kelas/Tahun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">Centang tahun/kelas yang ingin dimasukkan ke dalam cetakan Kartu SPP (agar tagihan tahun berikutnya tidak ikut ter-include).</p>
                @foreach ($monthlyByYear->keys() as $y)
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="years[]" value="{{ $y }}" id="print_year_{{ $y }}" checked>
                        <label class="form-check-label" for="print_year_{{ $y }}">
                            Kelas {{ $y }}
                        </label>
                    </div>
                @endforeach
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">
                    <i class="fa-solid fa-print me-1"></i> Cetak Kartu SPP
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Input Pembayaran Admin --}}
<div class="modal fade" id="payModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" action="{{ route('treasurer.spp.payment.store', $student->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="payment_id" id="modal_payment_id">
            <div class="modal-header">
                <h5 class="modal-title" id="modal_label">Input Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">Input oleh Admin Keuangan otomatis berstatus <strong>ACC</strong>.</p>
                <div class="mb-3">
                    <label class="form-label">Jumlah Dibayarkan (Rp)</label>
                    <input type="number" min="0" name="amount_paid" id="modal_amount_paid" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal Dibayarkan</label>
                    <input type="date" name="paid_at" id="modal_paid_at" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="notes" id="modal_notes" class="form-control" placeholder="Lunas / Include uang masuk / Cicilan">
                </div>
                <div class="mb-3">
                    <label class="form-label">Bukti Transfer (Opsional)</label>
                    <input type="file" name="proof_file" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pembayaran</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-pay').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('modal_payment_id').value = this.dataset.id;
            document.getElementById('modal_label').textContent = 'Input Pembayaran — ' + this.dataset.label;
            document.getElementById('modal_amount_paid').value = this.dataset.paid;
            document.getElementById('modal_paid_at').value = this.dataset.date;
            document.getElementById('modal_notes').value = this.dataset.notes || '';
            new bootstrap.Modal(document.getElementById('payModal')).show();
        });
    });
});
</script>
@endsection
