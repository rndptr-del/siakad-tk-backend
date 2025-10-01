<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index() {
    $gurus = Guru::all()->map(function ($guru) {
        if ($guru->foto) {
            $guru->foto_url = asset('storage/'.$guru->foto);
        }
        return $guru;
    });

    return response()->json($gurus);
    }

    public function store(Request $request)
    {
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|unique:gurus',
        'no_hp' => 'nullable|string|max:15',
        'mata_pelajaran' => 'nullable|string|max:255',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        $path = $request->file('foto')->store('fotos', 'public');
        $validated['foto'] = $path;
    }

    $guru = Guru::create($validated);

    return response()->json($guru, 201);
    }


    public function show($id) {
    $guru = Guru::findOrFail($id);
    if ($guru->foto) {
        $guru->foto_url = asset('storage/'.$guru->foto);
    }
    return response()->json($guru);
    }

    public function update(Request $request, $id) {
        $guru = Guru::findOrFail($id);
        $guru->update($request->all());
        return response()->json($guru);
    }

    public function destroy($id) {
        Guru::destroy($id);
        return response()->json(null, 204);
    }
}
