<?php

namespace App\Http\Controllers;

use App\Models\Gerobak;

class MappingGerobakController extends Controller
{
    public function index()
    {
        // ambil semua data gerobak + urutkan
        $gerobaks = Gerobak::orderBy('nama_gerobak', 'asc')->get();

        // optional: filter data yang punya koordinat valid
        $gerobaks = $gerobaks->filter(function ($g) {
            return !is_null($g->latitude) && !is_null($g->longitude);
        });

        return view('mapping-gerobak', [
            'gerobaks' => $gerobaks
        ]);
    }
}
