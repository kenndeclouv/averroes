@extends('layouts.app')
@section('title', 'Kartu SPP - ' . $student->full_name)

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-upload-proof').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('upload_payment_id').value = this.dataset.id;
            document.getElementById('upload_modal_label').textContent = 'Upload Bukti Transfer — ' + this.dataset.label;
            document.getElementById('upload_amount_paid').value = this.dataset.due;
            new bootstrap.Modal(document.getElementById('uploadProofModal')).show();
        });
    });
});
</script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kartu SPP — {{ $student->full_name }}</h4>
            <p class="text-muted mb-0">NISN: {{ $student->nisn ?? '-' }}</p>
        </div>
        <a href="{{ route('parent.spp.index') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (!$commitment)
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                Data komitmen biaya pendidikan untuk santri ini belum diisi oleh Admin Keuangan.
            </div>
        </div>
    @else
        <div class="card mb-4 border-danger">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted d-block">Total Tunggakan s.d. Bulan Ini</small>
                    <h4 class="fw-bold {{ $totalArrears > 0 ? 'text-danger' : 'text-success' }} mb-0">
                        Rp {{ number_format($totalArrears, 0, ',', '.') }}
                    </h4>
                </div>
                <span class="badge {{ $totalArrears > 0 ? 'bg-label-danger' : 'bg-label-success' }} fs-6">
                    {{ $totalArrears > 0 ? 'Ada Tunggakan' : 'Lunas' }}
                </span>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">A. Biaya Tahunan</h5>
            </div>
            <div class="card-datatable table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama Pembayaran</th>
                            <th class="text-end">Tagihan</th>
                            <th class="text-end">Terbayar</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($annualPayments as $item)
                            @php
                                $paid = $item->status === 'approved' ? (int) $item->amount_paid : 0;
                                $sisa = max(0, (int) $item->amount_due - $paid);
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $item->label }}</td>
                                <td class="text-end">Rp {{ number_format($item->amount_due, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($paid, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if ($item->status === 'pending')
                                        <span class="badge bg-warning text-dark">Menunggu ACC</span>
                                    @elseif ($sisa === 0)
                                        <span class="badge bg-label-success">Lunas</span>
                                    @else
                                        <span class="badge bg-label-danger">Belum Lunas</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($sisa > 0 && $item->status !== 'pending')
                                        <button type="button" class="btn btn-sm btn-primary btn-upload-proof"
                                                data-id="{{ $item->id }}"
                                                data-label="{{ $item->label }}"
                                                data-due="{{ $sisa }}">
                                            <i class="fa-solid fa-upload me-1"></i> Upload Bukti
                                        </button>
                                    @elseif ($item->proof_url)
                                        <a href="{{ $item->proof_url }}" target="_blank" class="btn btn-sm btn-outline-info">Lihat Bukti</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @foreach ($monthlyByYear as $year => $items)
            <div class="card mb-4">
                <div class="card-header border-bottom">
                    <h5 class="card-title mb-0">B. SPP (Uang Makan) & Laundry — Kelas {{ $year }}</h5>
                </div>
                <div class="card-datatable table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th class="text-end">Tagihan</th>
                                <th class="text-end">Terbayar</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                @php
                                    $paid = $item->status === 'approved' ? (int) $item->amount_paid : 0;
                                    $sisa = max(0, (int) $item->amount_due - $paid);
                                @endphp
                                <tr>
                                    <td>{{ $item->label }}</td>
                                    <td class="text-end">Rp {{ number_format($item->amount_due, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($paid, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        @if ($item->status === 'pending')
                                            <span class="badge bg-warning text-dark">Menunggu ACC</span>
                                        @elseif ($sisa === 0)
                                            <span class="badge bg-label-success">Lunas</span>
                                        @else
                                            <span class="badge bg-label-danger">Belum Lunas</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($sisa > 0 && $item->status !== 'pending')
                                            <button type="button" class="btn btn-sm btn-primary btn-upload-proof"
                                                    data-id="{{ $item->id }}"
                                                    data-label="{{ $item->label }}"
                                                    data-due="{{ $sisa }}">
                                                <i class="fa-solid fa-upload me-1"></i> Upload Bukti
                                            </button>
                                        @elseif ($item->proof_url)
                                            <a href="{{ $item->proof_url }}" target="_blank" class="btn btn-sm btn-outline-info">Lihat Bukti</a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach

        {{-- Modal Upload Bukti Transfer --}}
        <div class="modal fade" id="uploadProofModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" action="{{ route('parent.spp.upload', $student->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="payment_id" id="upload_payment_id">
                    <div class="modal-header">
                        <h5 class="modal-title" id="upload_modal_label">Upload Bukti Transfer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-3">Bukti transfer yang diupload akan berstatus <strong>Menunggu ACC</strong> hingga diverifikasi Admin Keuangan.</p>
                        <div class="mb-3">
                            <label class="form-label">Nominal Transfer (Rp)</label>
                            <input type="number" min="1" name="amount_paid" id="upload_amount_paid" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Transfer</label>
                            <input type="date" name="paid_at" class="form-control" value="{{ now()->format('Y-m-d') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">File Bukti Transfer (JPG/PNG/PDF, max 4MB)</label>
                            <input type="file" name="proof_file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <input type="text" name="notes" class="form-control" placeholder="Contoh: Transfer BSI a.n. Bapak ...">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Kirim Bukti Transfer</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
