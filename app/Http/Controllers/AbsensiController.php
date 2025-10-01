<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index() {
        return response()->json(Absensi::with(['siswa','mapel'])->get());
    }

    public function store(Request $request)
{
    $data = $request->all();

    // Kalau input berupa array absensi (batch)
    if (isset($data[0]) && is_array($data[0])) {
        foreach ($data as $item) {
            Absensi::create([
                'siswa_id' => $item['siswa_id'],
                'tanggal'  => $item['tanggal'],
                'status'   => $item['status'],
            ]);
        }
        return response()->json(['message' => 'Absensi batch berhasil disimpan'], 201);
    }

    // Kalau single absensi
    $absensi = Absensi::create([
        'siswa_id' => $request->siswa_id,
        'tanggal'  => $request->tanggal,
        'status'   => $request->status,
    ]);

    return response()->json($absensi, 201);
}



    public function show($id) {
        return response()->json(Absensi::with(['siswa','mapel'])->findOrFail($id));
    }

    public function update(Request $request, $id) {
        $absensi = Absensi::findOrFail($id);
        $absensi->update($request->all());
        return response()->json($absensi);
    }

    public function destroy($id) {
        Absensi::destroy($id);
        return response()->json(null, 204);
    }
}

