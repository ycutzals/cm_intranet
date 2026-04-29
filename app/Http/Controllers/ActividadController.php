<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Actividad;

class ActividadController extends Controller
{
    /**
     * Mostrar listado de actividades
     */
    public function index()
    {
        $actividades = Actividad::all();
        return view('admin.actividades.index', compact('actividades'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('admin.actividades.create');
    }

    /**
     * Guardar nueva actividad
     */
    public function store(Request $request)
    {
        Actividad::create($request->all());

        return redirect()->route('admin.actividades.index')
            ->with('success', 'Actividad creada correctamente');
    }

    /**
     * Mostrar detalle (galería)
     */
    public function show($id)
    {
        $actividad = Actividad::findOrFail($id);
        $multimedia = $actividad->multimedia;

        return view('admin.actividades.show', compact('actividad', 'multimedia'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
    {
        $actividad = Actividad::findOrFail($id);
        return view('admin.actividades.edit', compact('actividad'));
    }

    /**
     * Actualizar actividad
     */
    public function update(Request $request, $id)
    {
        $actividad = Actividad::findOrFail($id);
        $actividad->update($request->all());

        return redirect()->route('admin.actividades.index')
            ->with('success', 'Actividad actualizada correctamente');
    }

    /**
     * Eliminar actividad
     */
    public function destroy($id)
    {
        $actividad = Actividad::findOrFail($id);
        $actividad->delete();

        return redirect()->route('admin.actividades.index')
            ->with('success', 'Actividad eliminada correctamente');
    }
}