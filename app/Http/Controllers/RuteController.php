<?php

namespace App\Http\Controllers;

use App\Models\Rute;

class RuteController extends Controller
{
    public function index()
    {
        $daftar = Rute::withCount('situs')->get();
        return view('rute.index', compact('daftar'));
    }

    public function show(string $slug)
    {
        $rute = Rute::where('slug', $slug)->with('situs')->firstOrFail();
        return view('rute.show', compact('rute'));
    }
}
