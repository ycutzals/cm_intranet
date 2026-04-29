<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Noticia;

class NoticiaAdminController extends Controller
{
    public function index()
    {
        $noticias = Noticia::latest()->get();
        return view('admin.noticias.index', compact('noticias'));
    }

    public function create()
    {
        return view('admin.noticias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required',
            'descripcion' => 'required',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('imagen')) {
            $ruta = $request->file('imagen')->store('noticias', 'public');
            $data['imagen'] = $ruta;
        }

        Noticia::create($data);

        return redirect()->route('admin.noticias.index')
            ->with('success', 'Noticia creada');
    }

    public function edit($id)
    {
        $noticia = Noticia::findOrFail($id);
        return view('admin.noticias.edit', compact('noticia'));
    }

    public function update(Request $request, $id)
    {
        $noticia = Noticia::findOrFail($id);

        $data = $request->all();

        if ($request->hasFile('imagen')) {
            $ruta = $request->file('imagen')->store('noticias', 'public');
            $data['imagen'] = $ruta;
        }

        $noticia->update($data);

        return redirect()->route('admin.noticias.index')
            ->with('success', 'Actualizada');
    }

    public function destroy($id)
    {
        $noticia = Noticia::findOrFail($id);
        $noticia->delete();

        return back()->with('success', 'Eliminada');
    }
}