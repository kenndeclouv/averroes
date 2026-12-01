@extends('layouts.app')
@section('title', 'Manajemen API Keys')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center">
            <h5 class="card-title">Daftar API Keys</h5>
        </div>
        <div class="card-body pb-0 pt-4">
            <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createApiKeyModal">
                    Buat API Key
                </button>
            </div>
        </div>
        <div class="card-datatable table-responsive text-start text-nowrap">
            <table class="table table-bordered" id="table">
                <thead>
                    <tr>
                        <th>Nama Kunci</th>
                        <th>Token</th>
                        <th>Terakhir Dipakai</th>
                        <th>Masa Berlaku</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($apiKeys as $key)
                        <tr>
                            <td>
                                {{ $key->name }}
                                <span class="badge {{ $key->is_active ? 'bg-success' : 'bg-secondary' }} ms-1">
                                    {{ $key->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <code>{{ $key->masked_key }}</code>
                                <button type="button" class="btn btn-sm btn-outline-secondary ms-1 copy-btn"
                                    data-copy="{{ $key->prefix }}••••••••{{ $key->last_four }}"
                                    data-bs-toggle="tooltip" title="Salin Prefix">
                                    <i class="fa-solid fa-copy"></i>
                                </button>
                            </td>
                            <td>{{ $key->last_used_at ? $key->last_used_at->diffForHumans() : 'Belum pernah' }}</td>
                            <td>
                                @if ($key->expires_at)
                                    @if ($key->expires_at->isPast())
                                        <span class="badge bg-danger">Kadaluarsa</span>
                                    @else
                                        {{ $key->expires_at->diffForHumans() }}
                                    @endif
                                @else
                                    Selamanya
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('superadmin.apikey.toggle', $key->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit"
                                        class="btn {{ $key->is_active ? 'btn-warning' : 'btn-success' }}"
                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="{{ $key->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="fa-solid {{ $key->is_active ? 'fa-pause' : 'fa-play' }}"></i>
                                    </button>
                                </form>
                                <x-delete :route="route('superadmin.apikey.destroy', $key->id)"
                                    :message="'Aplikasi yang menggunakan kunci ini akan langsung kehilangan akses!'"
                                    :title="'Cabut API Key'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal 1: Generate API Key Baru -->
<div class="modal fade" id="createApiKeyModal" tabindex="-1" aria-labelledby="createApiKeyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title" id="createApiKeyModalLabel">
                    <i class="fa-solid fa-key me-2 text-primary"></i> Buat API Key Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('superadmin.apikey.store') }}" method="POST">
                @csrf
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label for="key_name" class="form-label fw-medium">Nama Kunci API <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="key_name" name="name"
                            placeholder="Contoh: Landing Page Averroes First" required autofocus>
                        <small class="text-muted">Gunakan nama yang menjelaskan aplikasi atau server yang akan menggunakan kunci ini.</small>
                    </div>

                    <div class="mb-3">
                        <label for="expires_in_days" class="form-label fw-medium">Masa Berlaku</label>
                        <select class="form-select" id="expires_in_days" name="expires_in_days">
                            <option value="">Selamanya (Tidak pernah kadaluarsa)</option>
                            <option value="30">30 Hari</option>
                            <option value="90">90 Hari</option>
                            <option value="365">1 Tahun (365 Hari)</option>
                        </select>
                        <small class="text-muted">Kunci akan otomatis nonaktif setelah masa berlaku habis.</small>
                    </div>

                    <div class="alert alert-info py-2 px-3 small mb-0">
                        <i class="fa-solid fa-shield-halved me-1"></i>
                        API Key akan di-hash secara aman menggunakan SHA-256. Kunci lengkap hanya dapat dilihat <strong>satu kali</strong> setelah dibuat.
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Generate Kunci
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 2: Popup Tampilkan Kunci Baru (Muncul Sekali Saja) -->
@if (session('new_api_key'))
<div class="modal fade" id="showNewKeyModal" tabindex="-1" aria-labelledby="showNewKeyModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-2 border-warning shadow-lg">
            <div class="modal-header bg-warning text-dark py-3">
                <h5 class="modal-title fw-bold text-dark" id="showNewKeyModalLabel">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> Simpan API Key Anda Sekarang!
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <p class="mb-2">API Key untuk <strong>"{{ session('new_api_key_name') }}"</strong> berhasil digenerate:</p>

                <div class="input-group mb-3">
                    <input type="text" class="form-control font-monospace fw-bold bg-light"
                        id="plainApiKeyInput" value="{{ session('new_api_key') }}" readonly>
                    <button class="btn btn-primary" type="button" id="copyNewKeyBtn" onclick="copyNewKey()">
                        <i class="fa-solid fa-copy me-1"></i> Salin
                    </button>
                </div>

                <div class="alert alert-warning py-2 px-3 small mb-0">
                    <i class="fa-solid fa-lock me-1"></i>
                    <strong>PENTING:</strong> Kunci ini hanya ditampilkan <u>sekali ini saja</u>. Segera salin dan simpan di file <code>.env</code> aplikasi klien Anda (misalnya di <code>averroes-first</code>). Setelah modal ini ditutup, Anda tidak akan bisa melihat kunci ini lagi.
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-dark" data-bs-dismiss="modal">
                    Saya Sudah Menyimpannya
                </button>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#table').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json'
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        // Otomatis buka modal popup jika ada key baru yang baru digenerate
        @if (session('new_api_key'))
            const showKeyModal = new bootstrap.Modal(document.getElementById('showNewKeyModal'));
            showKeyModal.show();
        @endif
    });

    // Fungsi salin key baru dari popup modal
    function copyNewKey() {
        const input = document.getElementById('plainApiKeyInput');
        input.select();
        input.setSelectionRange(0, 99999); // Untuk mobile
        navigator.clipboard.writeText(input.value).then(() => {
            const btn = document.getElementById('copyNewKeyBtn');
            btn.innerHTML = '<i class="fa-solid fa-check me-1"></i> Tersalin!';
            btn.classList.replace('btn-primary', 'btn-success');
            setTimeout(() => {
                btn.innerHTML = '<i class="fa-solid fa-copy me-1"></i> Salin';
                btn.classList.replace('btn-success', 'btn-primary');
            }, 2500);
        });
    }

    // Salin string biasa
    document.querySelectorAll('.copy-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const textToCopy = this.getAttribute('data-copy');
            navigator.clipboard.writeText(textToCopy).then(() => {
                const originalHtml = this.innerHTML;
                this.innerHTML = '<i class="fa-solid fa-check text-success"></i>';
                setTimeout(() => {
                    this.innerHTML = originalHtml;
                }, 1500);
            });
        });
    });
</script>
@endsection

