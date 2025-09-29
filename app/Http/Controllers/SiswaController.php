<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index() {
        return response()->json(Siswa::with('kelas')->get());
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
