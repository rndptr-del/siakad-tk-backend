<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index() {
        return response()->json(Pembayaran::with('siswa')->get());
    }

    public function store(Request $request) {
        $pembayaran = Pembayaran::create($request->all());
        return response()->json($pembayaran, 201);
    }

    public function show($id) {
        return response()->json(Pembayaran::with('siswa')->findOrFail($id));
    }

    public function update(Request $request, $id) {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update($request->all());
        return response()->json($pembayaran);
    }

    public function destroy($id) {
        Pembayaran::destroy($id);
        return response()->json(null, 204);
    }
}

