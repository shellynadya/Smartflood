<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\LokasiSensor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class LaporanApiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        
        if ($user->role === 'admin') {
            $laporans = Laporan::with(['user', 'lokasiSensor'])->latest()->get();
        } else {
            $laporans = Laporan::where('user_id', $user->id)->with('lokasiSensor')->latest()->get();
        }

        return response()->json([
            'success' => true,
            'data' => $laporans
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lokasi_sensor_id' => 'required|exists:lokasi_sensors,id',
            'ketinggian_air' => 'required|integer|min:0',
            'status_risiko' => 'required|string|in:Rendah,Sedang,Tinggi',
            'deskripsi' => 'required|string',
            'foto_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('foto_bukti')) {
            $data['foto_bukti'] = $request->file('foto_bukti')->store('laporan', 'public');
        }

        $laporan = Laporan::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil dibuat',
            'data' => $laporan->load(['user', 'lokasiSensor'])
        ], 201);
    }

    public function show(Request $request, string $id)
    {
        $laporan = Laporan::with(['user', 'lokasiSensor'])->findOrFail($id);
        $user = $request->user();

        if ($user->role !== 'admin' && $laporan->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $laporan
        ]);
    }

    public function update(Request $request, string $id)
    {
        $laporan = Laporan::findOrFail($id);
        $user = $request->user();

        if ($user->role !== 'admin' && $laporan->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'lokasi_sensor_id' => 'required|exists:lokasi_sensors,id',
            'ketinggian_air' => 'required|integer|min:0',
            'status_risiko' => 'required|string|in:Rendah,Sedang,Tinggi',
            'deskripsi' => 'required|string',
            'foto_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('foto_bukti')) {
            if ($laporan->foto_bukti) {
                Storage::disk('public')->delete($laporan->foto_bukti);
            }
            $data['foto_bukti'] = $request->file('foto_bukti')->store('laporan', 'public');
        }

        $laporan->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil diperbarui',
            'data' => $laporan->load(['user', 'lokasiSensor'])
        ]);
    }

    public function destroy(Request $request, string $id)
    {
        $laporan = Laporan::findOrFail($id);
        $user = $request->user();

        if ($user->role !== 'admin' && $laporan->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak'
            ], 403);
        }

        if ($laporan->foto_bukti) {
            Storage::disk('public')->delete($laporan->foto_bukti);
        }

        $laporan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil dihapus'
        ]);
    }
}
