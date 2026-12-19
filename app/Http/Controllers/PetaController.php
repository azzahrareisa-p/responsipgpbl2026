<?php

namespace App\Http\Controllers;

use App\Models\Situs;

class PetaController extends Controller
{
    public function index()
    {
        return view('peta', [
            'tahunMin' => Situs::min('tahun') ?? 1700,
            'tahunMax' => Situs::max('tahun') ?? 2000,
        ]);
    }

    public function data()
    {
        return Situs::select('id', 'nama', 'slug', 'kategori', 'tahun', 'lat', 'lng')->get();
    }

    public function show(string $slug)
    {
        $situs = Situs::where('slug', $slug)->with('rute')->firstOrFail();
        return view('situs.show', compact('situs'));
    }

    public function paspor()
    {
        return view('paspor');
    }
}
