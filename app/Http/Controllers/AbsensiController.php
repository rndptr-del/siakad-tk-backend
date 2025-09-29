<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index() {
        return response()->json(Absensi::with(['siswa','mapel'])->get());
    }

    public function store(Request $request) {
        $absensi = Absensi::create($request->all());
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

