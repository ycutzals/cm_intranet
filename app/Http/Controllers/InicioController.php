<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Noticia; // 🔥 IMPORTANTE

class InicioController extends Controller
{
    public function index()
{
    $noticias = Noticia::latest()->get();

    return view('inicio.inicio', compact('noticias'));
}
}