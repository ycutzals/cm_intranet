<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Directorio;
use App\Models\Agencia;
use App\Models\Puesto;

class DirectorioController
{
    public function index(Request $request)
    {
        $query = \App\Models\Directorio::query();

        // 🔍 FILTROS
        if ($request->nombre) {
            $query->where('nombre', 'like', '%' . $request->nombre . '%');
        }

        if ($request->agencia_id) {
            $query->where('agencia_id', $request->agencia_id);
        }

        if ($request->puesto_id) {
            $query->where('puesto_id', $request->puesto_id);
        }

        // 🚨 SOLO MOSTRAR SI HAY FILTROS
        if ($request->nombre || $request->agencia_id || $request->puesto_id) {
            $directorios = $query->with(['agencia', 'puesto'])->get();
        } else {
            $directorios = collect(); // vacío
        }

        $agencias = \App\Models\Agencia::orderBy('nombre')->get();
        $puestos = \App\Models\Puesto::orderBy('nombre')->get();

        return view('directorio.index', compact('directorios', 'agencias', 'puestos'));
    }

    // 🔐 ADMIN
    public function admin(Request $request)
    {
        $puestos = Puesto::orderBy('nombre')->get();

        $directorios = Directorio::all();
        $agencias = Agencia::orderBy('nombre')->get(); // 🔥 FALTABA ESTO
        $edit = null;

        if ($request->edit) {
            $edit = Directorio::find($request->edit);
        }

        $agencias = Agencia::orderBy('nombre')->get();

        return view('admin.directorio', compact('directorios', 'edit', 'agencias', 'puestos'));
    }

    // ➕ CREAR
    public function store(Request $request)
    {
        Directorio::create([
            'agencia_id' => $request->agencia_id,
            'puesto_id' => $request->puesto_id, //
            'nombre' => $request->nombre,
            'celular' => $request->celular,
            'extension' => $request->extension,
            'correo' => $request->correo,
            'informacion' => $request->informacion
        ]);

        return redirect('/admin/directorio');
    }

    // ✏️ ACTUALIZAR
    public function update(Request $request, $id)
    {
        Directorio::find($id)->update([
            'agencia_id' => $request->agencia_id,
            'puesto_id' => $request->puesto_id, // 🔥 AQUÍ
            'nombre' => $request->nombre,
            'celular' => $request->celular,
            'extension' => $request->extension,
            'correo' => $request->correo,
            'informacion' => $request->informacion
        ]);

        return redirect('/admin/directorio');
    }

    // 🗑️ ELIMINAR
    public function destroy($id)
    {
        Directorio::find($id)->delete();
        return redirect('/admin/directorio');
    }
}
