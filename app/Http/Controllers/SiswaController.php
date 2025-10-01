<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request) {
    $query = Siswa::with('kelas');

    // jika ada query kelas_id, filter siswa berdasarkan kelas
    if ($request->has('kelas_id')) {
        $query->where('kelas_id', $request->kelas_id);
    }

    return response()->json($query->get());
}

    public function store(Request $request) {
        $siswa = Siswa::create($request->all());
        return response()->json($siswa, 201);
    }

    public function show($id) {
        return response()->json(Siswa::with('kelas')->findOrFail($id));
    }

    public function update(Request $request, $id) {
        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->all());
        return response()->json($siswa);
    }

    public function destroy($id) {
        Siswa::destroy($id);
        return response()->json(null, 204);
    }
}
