<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Multimedia;
use App\Models\Actividad;

class MultimediaAdminController extends Controller
{
    // ✅ LISTADO
    public function index()
    {
        $multimedias = Multimedia::with('actividad')->get();

        return view('admin.multimedia.index', compact('multimedias'));
    }

    // ✅ FORM CREAR
    public function create()
    {
        $actividades = Actividad::all();

        return view('admin.multimedia.create', compact('actividades'));
    }

    // ✅ GUARDAR
 public function store(Request $request)
{
    $request->validate([
        'tipo' => 'required',
        'actividad_id' => 'required',
        'archivos.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4,avi,mov',
        'url' => 'nullable'
    ]);

    // 📁 MULTIPLES ARCHIVOS
    if ($request->hasFile('archivos')) {

        foreach ($request->file('archivos') as $file) {

            $ruta = $file->store('multimedia', 'public');

            Multimedia::create([
                'titulo' => $file->getClientOriginalName(),
                'tipo' => $request->tipo,
                'actividad_id' => $request->actividad_id,
                'archivo' => $ruta,
                'url' => null
            ]);
        }
    }

    // 🌐 VIDEO YOUTUBE (se guarda uno)
    if ($request->tipo == 'video' && $request->url) {
        $url = str_replace("watch?v=", "embed/", $request->url);

        Multimedia::create([
            'titulo' => $request->titulo,
            'tipo' => 'video',
            'actividad_id' => $request->actividad_id,
            'archivo' => null,
            'url' => $url
        ]);
    }

    return redirect()->route('admin.multimedia.index')
        ->with('success', 'Archivos subidos correctamente');
}

    // 🔥 👉 ESTE ERA EL QUE TE FALTABA
    public function show($id)
    {
        $multimedia = Multimedia::findOrFail($id);

        return view('admin.multimedia.show', compact('multimedia'));
    }

    // ✅ FORM EDITAR
    public function edit($id)
    {
        $multimedia = Multimedia::findOrFail($id);
        $actividades = Actividad::all();

        return view('admin.multimedia.edit', compact('multimedia', 'actividades'));
    }

    // ✅ ACTUALIZAR
    public function update(Request $request, $id)
    {
        $multimedia = Multimedia::findOrFail($id);

        $data = $request->all();

        if ($request->hasFile('archivo')) {
            $ruta = $request->file('archivo')->store('multimedia', 'public');
            $data['archivo'] = $ruta;
            $data['url'] = null;
        }

        if ($request->tipo == 'video' && $request->url) {
            $url = str_replace("watch?v=", "embed/", $request->url);
            $data['url'] = $url;
            $data['archivo'] = null;
        }

        $multimedia->update($data);

        return redirect()->route('admin.multimedia.index')
            ->with('success', 'Actualizado correctamente');
    }

    // ✅ ELIMINAR
    public function destroy($id)
    {
        $multimedia = Multimedia::findOrFail($id);
        $multimedia->delete();

        return redirect()->route('admin.multimedia.index')
            ->with('success', 'Eliminado correctamente');
    }
}