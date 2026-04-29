<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PuntoServicio;

class PuntoServicioController extends Controller
{
    public function index()
    {
        $puntos = PuntoServicio::all();

        return view('puntos_servicio.index', compact('puntos'));
    }
}