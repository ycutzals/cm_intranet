<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PuntoServicio;

class PuntoServicioController extends Controller
{
    public function index()
    {
        $puntos = PuntoServicio::all();
        return view('admin.puntos_servicio.index', compact('puntos'));
    }

    public function create()
    {
        return view('admin.puntos_servicio.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        // Guardar imagen
        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('puntos', 'public');
        }

        PuntoServicio::create($data);

        return redirect()->route('admin.puntos-servicio.index')
            ->with('success', 'Punto creado correctamente');
    }

    public function edit($id)
    {
        $punto = PuntoServicio::findOrFail($id);
        return view('admin.puntos_servicio.edit', compact('punto'));
    }

    public function update(Request $request, $id)
    {
        $punto = PuntoServicio::findOrFail($id);
        $punto->update($request->all());

        return redirect()->route('admin.puntos-servicio.index');
    }

    public function destroy($id)
    {
        $punto = PuntoServicio::findOrFail($id);
        $punto->delete();

        return redirect()->route('admin.puntos-servicio.index');
    }
}
