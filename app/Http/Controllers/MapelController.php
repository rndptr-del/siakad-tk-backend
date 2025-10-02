<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index() {
        return response()->json(Mapel::with(['guru', 'kelas'])->get());
    }

    public function store(Request $request) {
        $mapel = Mapel::create($request->all());
        return response()->json($mapel, 201);
    }

    public function show($id) {
        return response()->json(Mapel::findOrFail($id));
    }

    public function update(Request $request, $id) {
        $mapel = Mapel::findOrFail($id);
        $mapel->update($request->all());
        return response()->json($mapel);
    }

    public function destroy($id) {
        Mapel::destroy($id);
        return response()->json(null, 204);
    }
}

