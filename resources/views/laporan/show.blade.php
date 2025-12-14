@extends('layouts.main')

@section('title', 'Detail Laporan - SmartFlood')

@section('content')
<h2 class="mb-4"><i class="bi bi-file-text"></i> Detail Laporan Banjir</h2>

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Lokasi Sensor:</strong>
                <p>
                    @if($laporan->lokasiSensor)
                        {{ $laporan->lokasiSensor->nama_lokasi }} - {{ $laporan->lokasiSensor->kecamatan }}
                    @else
                        <span class="text-muted">Lokasi tidak ditemukan</span>
                    @endif
                </p>
            </div>
            <div class="col-md-6">
                <strong>Dilaporkan Oleh:</strong>
                <p>
                    @if($laporan->user)
                        {{ $laporan->user->name }}
                    @else
                        <span class="text-muted">User tidak ditemukan</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Ketinggian Air:</strong>
                <p>{{ $laporan->ketinggian_air }} cm</p>
            </div>
            <div class="col-md-6">
                <strong>Status Risiko:</strong>
                <p>
                    @if($laporan->status_risiko == 'Tinggi')
                        <span class="badge bg-danger">{{ $laporan->status_risiko }}</span>
                    @elseif($laporan->status_risiko == 'Sedang')
                        <span class="badge bg-warning">{{ $laporan->status_risiko }}</span>
                    @else
                        <span class="badge bg-success">{{ $laporan->status_risiko }}</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="mb-3">
            <strong>Deskripsi:</strong>
            <p style="white-space: pre-wrap;">{{ $laporan->deskripsi }}</p>
        </div>

        @if($laporan->foto_bukti)
            <div class="mb-3">
                <strong>Foto Bukti:</strong>
                <div class="mt-2">
                    @php
                        $fileExtension = strtolower(pathinfo($laporan->foto_bukti, PATHINFO_EXTENSION));
                        $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']);
                        $fileUrl = asset('storage/' . $laporan->foto_bukti);
                    @endphp
                    
                    @if($isImage)
                        <div class="mb-2">
                            <img src="{{ $fileUrl }}" alt="Foto Bukti" class="img-fluid" style="max-width: 100%; max-height: 500px; border: 1px solid #e2e8f0;">
                        </div>
                    @endif
                    
                    <div>
                        <a href="{{ $fileUrl }}" target="_blank" class="btn btn-info">
                            <i class="bi bi-{{ $isImage ? 'image' : 'file-earmark' }}"></i> 
                            {{ $isImage ? 'Lihat Foto' : 'Download File' }}
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <div class="mb-3">
            <strong>Tanggal Dibuat:</strong>
            <p>{{ $laporan->created_at->format('d/m/Y H:i:s') }}</p>
        </div>

        <div class="mb-3">
            <strong>Terakhir Diupdate:</strong>
            <p>{{ $laporan->updated_at->format('d/m/Y H:i:s') }}</p>
        </div>

        <div class="d-flex gap-2">
            @if(auth()->user()->role === 'admin' || $laporan->user_id === auth()->id())
                <a href="{{ route('laporan.edit', $laporan->id) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="{{ route('laporan.destroy', $laporan->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus laporan ini?')">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
            @endif
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection
