<?php

namespace App\Http\Controllers;

use App\Models\LokasiSensor;
use Illuminate\Http\Request;

class LokasiSensorController extends Controller
{
    //

    public function index()
    {
        $lokasiSensors = LokasiSensor::latest()->get();
        return view('lokasi-sensor.index', compact('lokasiSensors'));
    }

    public function create()
    {
        return view('lokasi-sensor.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $lokasiSensor = LokasiSensor::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Lokasi sensor berhasil ditambahkan',
                'data' => $lokasiSensor
            ]);
        }

        return redirect()->route('lokasi-sensor.index')->with('success', 'Lokasi sensor berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $lokasiSensor = LokasiSensor::findOrFail($id);
        return view('lokasi-sensor.show', compact('lokasiSensor'));
    }

    public function edit(string $id)
    {
        $lokasiSensor = LokasiSensor::findOrFail($id);
        return view('lokasi-sensor.edit', compact('lokasiSensor'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $lokasiSensor = LokasiSensor::findOrFail($id);
        $lokasiSensor->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Lokasi sensor berhasil diperbarui',
                'data' => $lokasiSensor
            ]);
        }

        return redirect()->route('lokasi-sensor.index')->with('success', 'Lokasi sensor berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $lokasiSensor = LokasiSensor::findOrFail($id);
        $lokasiSensor->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Lokasi sensor berhasil dihapus'
            ]);
        }

        return redirect()->route('lokasi-sensor.index')->with('success', 'Lokasi sensor berhasil dihapus');
    }
}
