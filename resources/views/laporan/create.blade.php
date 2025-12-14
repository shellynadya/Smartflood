@extends('layouts.main')

@section('title', 'Buat Laporan - SmartFlood')

@section('content')
<h2 class="mb-4"><i class="bi bi-plus-circle"></i> Buat Laporan Banjir</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <h5><i class="bi bi-exclamation-triangle"></i> Terjadi kesalahan:</h5>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form action="/laporan" method="POST" enctype="multipart/form-data" id="laporanForm">
            @csrf
            <div class="mb-3">
                <label for="lokasi_sensor_id" class="form-label">Lokasi Sensor</label>
                <select class="form-select @error('lokasi_sensor_id') is-invalid @enderror" 
                        id="lokasi_sensor_id" name="lokasi_sensor_id" required>
                    <option value="">Pilih Lokasi</option>
                    @foreach($lokasiSensors as $lokasi)
                        <option value="{{ $lokasi->id }}" {{ old('lokasi_sensor_id') == $lokasi->id ? 'selected' : '' }}>
                            {{ $lokasi->nama_lokasi }} - {{ $lokasi->kecamatan }}
                        </option>
                    @endforeach
                </select>
                @error('lokasi_sensor_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="ketinggian_air" class="form-label">Ketinggian Air (cm)</label>
                <input type="number" class="form-control @error('ketinggian_air') is-invalid @enderror" 
                       id="ketinggian_air" name="ketinggian_air" value="{{ old('ketinggian_air') }}" 
                       min="0" required>
                @error('ketinggian_air')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="status_risiko" class="form-label">Status Risiko</label>
                <select class="form-select @error('status_risiko') is-invalid @enderror" 
                        id="status_risiko" name="status_risiko" required>
                    <option value="">Pilih Status</option>
                    <option value="Rendah" {{ old('status_risiko') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                    <option value="Sedang" {{ old('status_risiko') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="Tinggi" {{ old('status_risiko') == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                </select>
                @error('status_risiko')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                          id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="foto_bukti" class="form-label">Foto Bukti (JPG/PNG/PDF, Max 2MB)</label>
                <input type="file" class="form-control @error('foto_bukti') is-invalid @enderror" 
                       id="foto_bukti" name="foto_bukti" accept="image/jpeg,image/png,application/pdf">
                @error('foto_bukti')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
