<?php

namespace App\Http\Controllers;

use App\Models\Actividad;

class MultimediaController extends Controller
{
    public function index()
    {
        $actividades = Actividad::with('multimedia')->get();

        return view('multimedia.index', compact('actividades'));
    }
}