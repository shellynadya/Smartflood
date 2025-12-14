<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\LokasiSensor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{

    public function index()
    {
        $user = auth()->user();
        
        if ($user->role === 'admin') {
            $laporans = Laporan::with(['user', 'lokasiSensor'])->latest()->get();
        } else {
            $laporans = Laporan::where('user_id', $user->id)->with('lokasiSensor')->latest()->get();
        }

        return view('laporan.index', compact('laporans'));
    }

    public function create()
    {
        $lokasiSensors = LokasiSensor::all();
        return view('laporan.create', compact('lokasiSensors'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'lokasi_sensor_id' => 'required|exists:lokasi_sensors,id',
                'ketinggian_air' => 'required|numeric|min:0',
                'status_risiko' => 'required|string|in:Rendah,Sedang,Tinggi',
                'deskripsi' => 'required|string',
                'foto_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            ]);

            // Convert ketinggian_air to integer
            $validated['ketinggian_air'] = (int) $validated['ketinggian_air'];
            $validated['user_id'] = auth()->id();

            if ($request->hasFile('foto_bukti')) {
                $validated['foto_bukti'] = $request->file('foto_bukti')->store('laporan', 'public');
            }

            $laporan = Laporan::create($validated);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Laporan berhasil dibuat',
                    'data' => $laporan->load(['user', 'lokasiSensor'])
                ]);
            }

            return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dibuat');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $e->errors()
                ], 422);
            }
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Error creating laporan: ' . $e->getMessage());
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'Terjadi kesalahan saat membuat laporan: ' . $e->getMessage())->withInput();
        }
    }

    public function show(string $id)
    {
        $laporan = Laporan::with(['user', 'lokasiSensor'])->findOrFail($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && $laporan->user_id !== $user->id) {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses untuk melihat laporan ini');
        }

        return view('laporan.show', compact('laporan'));
    }

    public function edit(string $id)
    {
        $laporan = Laporan::findOrFail($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && $laporan->user_id !== $user->id) {
            abort(403, 'Akses ditolak');
        }

        $lokasiSensors = LokasiSensor::all();
        return view('laporan.edit', compact('laporan', 'lokasiSensors'));
    }

    public function update(Request $request, string $id)
    {
        $laporan = Laporan::findOrFail($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && $laporan->user_id !== $user->id) {
            abort(403, 'Akses ditolak');
        }

        $validated = $request->validate([
            'lokasi_sensor_id' => 'required|exists:lokasi_sensors,id',
            'ketinggian_air' => 'required|numeric|min:0',
            'status_risiko' => 'required|string|in:Rendah,Sedang,Tinggi',
            'deskripsi' => 'required|string',
            'foto_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $validated['ketinggian_air'] = (int) $validated['ketinggian_air'];

        if ($request->hasFile('foto_bukti')) {
            if ($laporan->foto_bukti) {
                Storage::disk('public')->delete($laporan->foto_bukti);
            }
            $validated['foto_bukti'] = $request->file('foto_bukti')->store('laporan', 'public');
        }

        $laporan->update($validated);

        return redirect()->route('dashboard')->with('success', 'Laporan berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $laporan = Laporan::findOrFail($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && $laporan->user_id !== $user->id) {
            abort(403, 'Akses ditolak');
        }

        if ($laporan->foto_bukti) {
            Storage::disk('public')->delete($laporan->foto_bukti);
        }

        $laporan->delete();

        return redirect()->route('dashboard')->with('success', 'Laporan berhasil dihapus');
    }
}
