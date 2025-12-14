@extends('layouts.main')

@section('title', 'Dashboard Admin - SmartFlood')

@section('content')
<h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard Admin</h2>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card" style="border-left: 4px solid #2563eb;">
            <div class="card-body">
                <h5 class="card-title" style="color: #64748b; font-size: 0.9rem; font-weight: 500;"><i class="bi bi-file-text"></i> Total Laporan</h5>
                <h2 class="mb-0" style="color: #1e293b; font-weight: 600;">{{ $totalLaporan }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card" style="border-left: 4px solid #10b981;">
            <div class="card-body">
                <h5 class="card-title" style="color: #64748b; font-size: 0.9rem; font-weight: 500;"><i class="bi bi-geo-alt"></i> Total Lokasi</h5>
                <h2 class="mb-0" style="color: #1e293b; font-weight: 600;">{{ $totalLokasi }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card" style="border-left: 4px solid #ef4444;">
            <div class="card-body">
                <h5 class="card-title" style="color: #64748b; font-size: 0.9rem; font-weight: 500;"><i class="bi bi-exclamation-triangle"></i> Risiko Tinggi</h5>
                <h2 class="mb-0" style="color: #1e293b; font-weight: 600;">{{ $laporanRisikoTinggi }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card" style="border-left: 4px solid #06b6d4;">
            <div class="card-body">
                <h5 class="card-title" style="color: #64748b; font-size: 0.9rem; font-weight: 500;"><i class="bi bi-clock-history"></i> Laporan Terbaru</h5>
                <h2 class="mb-0" style="color: #1e293b; font-weight: 600;">{{ $laporanTerbaru->count() }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-list-ul"></i> Laporan Terbaru</h5>
    </div>
    <div class="card-body">
        @if($laporanTerbaru->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Lokasi</th>
                            <th>User</th>
                            <th>Ketinggian Air</th>
                            <th>Status Risiko</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($laporanTerbaru as $index => $laporan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $laporan->lokasiSensor->nama_lokasi }}</td>
                                <td>{{ $laporan->user->name }}</td>
                                <td>{{ $laporan->ketinggian_air }} cm</td>
                                <td>
                                    @if($laporan->status_risiko == 'Tinggi')
                                        <span class="badge bg-danger">{{ $laporan->status_risiko }}</span>
                                    @elseif($laporan->status_risiko == 'Sedang')
                                        <span class="badge bg-warning">{{ $laporan->status_risiko }}</span>
                                    @else
                                        <span class="badge bg-success">{{ $laporan->status_risiko }}</span>
                                    @endif
                                </td>
                                <td>{{ $laporan->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('laporan.show', $laporan->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('laporan.edit', $laporan->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('laporan.destroy', $laporan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center">Belum ada laporan</p>
        @endif
    </div>
</div>
@endsection

