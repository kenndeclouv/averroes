@extends('layouts.app')
@section('title', 'Komitmen Biaya - ' . $student->full_name)

@section('page-script')
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%'
        });
    });
</script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Komitmen Biaya Pendidikan</h4>
            <p class="text-muted mb-0">{{ $student->full_name }} &middot; NISN: {{ $student->nisn ?? '-' }}</p>
        </div>
        <a href="{{ route('treasurer.spp.index') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('treasurer.spp.commitment.save', $student->id) }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="laundry_fee">Laundry (per bulan)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" min="0" step="1000" class="form-control @error('laundry_fee') is-invalid @enderror"
                                   id="laundry_fee" name="laundry_fee"
                                   value="{{ old('laundry_fee', $commitment->laundry_fee ?? 50000) }}" required>
                        </div>
                        @error('laundry_fee')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="monthly_spp_fee">Bulanan — SPP & Uang Makan (per bulan)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" min="0" step="1000" class="form-control @error('monthly_spp_fee') is-invalid @enderror"
                                   id="monthly_spp_fee" name="monthly_spp_fee"
                                   value="{{ old('monthly_spp_fee', $commitment->monthly_spp_fee ?? 2000000) }}" required>
                        </div>
                        @error('monthly_spp_fee')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="initial_fee">Biaya Awal Masuk</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" min="0" step="1000" class="form-control @error('initial_fee') is-invalid @enderror"
                                   id="initial_fee" name="initial_fee"
                                   value="{{ old('initial_fee', $commitment->initial_fee ?? 0) }}" required>
                        </div>
                        @error('initial_fee')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="reregistration_fee">Daftar Ulang (per tahun / kelas)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" min="0" step="1000" class="form-control @error('reregistration_fee') is-invalid @enderror"
                                   id="reregistration_fee" name="reregistration_fee"
                                   value="{{ old('reregistration_fee', $commitment->reregistration_fee ?? 0) }}" required>
                        </div>
                        @error('reregistration_fee')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="start_period">Mulai Periode Tagihan</label>
                        <input type="date" class="form-control @error('start_period') is-invalid @enderror"
                               id="start_period" name="start_period"
                               value="{{ old('start_period', optional($commitment?->start_period)->format('Y-m-d') ?? now()->year . '-07-01') }}" required>
                        <div class="form-text">Umumnya mulai 1 Juli tahun ajaran masuk.</div>
                        @error('start_period')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="total_years">Jumlah Tahun / Kelas</label>
                        <select class="select2 form-select @error('total_years') is-invalid @enderror" id="total_years" name="total_years" required>
                            @for ($y = 1; $y <= 6; $y++)
                                <option value="{{ $y }}" {{ old('total_years', $commitment->total_years ?? 3) == $y ? 'selected' : '' }}>
                                    {{ $y }} Tahun (Kelas 1 {{ $y > 1 ? 's.d. ' . $y : '' }})
                                </option>
                            @endfor
                        </select>
                        @error('total_years')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold" for="notes">Catatan (Opsional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2">{{ old('notes', $commitment->notes ?? '') }}</textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan & Generate Kartu SPP
                    </button>
                    @if ($commitment)
                        <a href="{{ route('treasurer.spp.show', $student->id) }}" class="btn btn-outline-secondary">
                            Lihat Kartu SPP
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
