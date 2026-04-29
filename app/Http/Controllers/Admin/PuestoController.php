<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Puesto;

class PuestoController extends Controller
{
    public function index(Request $request)
    {
        $puestos = Puesto::orderBy('id','desc')->get();
        $edit = null;

        if ($request->edit) {
            $edit = Puesto::find($request->edit);
        }

        return view('admin.puestos', compact('puestos','edit'));
    }

    public function store(Request $request)
    {
        Puesto::create([
            'nombre' => $request->nombre
        ]);

        return redirect('/admin/puestos');
    }

    public function update(Request $request, $id)
    {
        Puesto::find($id)->update([
            'nombre' => $request->nombre
        ]);

        return redirect('/admin/puestos');
    }

    public function destroy($id)
    {
        Puesto::find($id)->delete();
        return redirect('/admin/puestos');
    }
}