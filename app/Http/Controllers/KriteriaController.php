<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::all();

        return view('prioritas.data-kriteria', compact('kriterias'));
    }
}