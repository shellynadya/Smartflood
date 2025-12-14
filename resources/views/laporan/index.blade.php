@extends('layouts.main')

@section('title', 'Laporan Banjir - SmartFlood')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-file-text"></i> Laporan Banjir</h2>
    <a href="{{ route('laporan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Buat Laporan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        @if(auth()->user()->role === 'admin')
                            <th>User</th>
                        @endif
                        <th>Lokasi</th>
                        <th>Ketinggian Air</th>
                        <th>Status Risiko</th>
                        <th>Foto</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporans as $index => $laporan)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            @if(auth()->user()->role === 'admin')
                                <td>{{ $laporan->user->name }}</td>
                            @endif
                            <td>{{ $laporan->lokasiSensor->nama_lokasi }}</td>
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
                            <td>
                                @if($laporan->foto_bukti)
                                    @php
                                        $fileExtension = strtolower(pathinfo($laporan->foto_bukti, PATHINFO_EXTENSION));
                                        $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']);
                                    @endphp
                                    <a href="{{ asset('storage/' . $laporan->foto_bukti) }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="bi bi-{{ $isImage ? 'image' : 'file-earmark-pdf' }}"></i> 
                                        {{ $isImage ? 'Lihat' : 'File' }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $laporan->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('laporan.show', $laporan->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(auth()->user()->role === 'admin' || $laporan->user_id === auth()->id())
                                        <a href="{{ route('laporan.edit', $laporan->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('laporan.destroy', $laporan->id) }}" method="POST" class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus laporan ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? '8' : '7' }}" class="text-center text-muted">
                                Belum ada laporan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.delete-form').on('submit', function(e) {
        if(!confirm('Yakin ingin menghapus?')) {
            e.preventDefault();
        }
    });
});
</script>
@endpush

