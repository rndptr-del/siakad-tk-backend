<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index() {
        return response()->json(Nilai::with(['siswa','mapel'])->get());
    }

    public function store(Request $request) {
        $nilai = Nilai::create($request->all());
        return response()->json($nilai, 201);
    }

    public function show($id) {
        return response()->json(Nilai::with(['siswa','mapel'])->findOrFail($id));
    }

    public function update(Request $request, $id) {
        $nilai = Nilai::findOrFail($id);
        $nilai->update($request->all());
        return response()->json($nilai);
    }

    public function destroy($id) {
        Nilai::destroy($id);
        return response()->json(null, 204);
    }
}

