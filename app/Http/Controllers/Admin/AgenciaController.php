<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agencia;

class AgenciaController extends Controller
{
    public function index(Request $request)
    {
        $agencias = Agencia::orderBy('id','desc')->get();
        $edit = null;

        if ($request->edit) {
            $edit = Agencia::find($request->edit);
        }

        return view('admin.agencias', compact('agencias','edit'));
    }

    public function store(Request $request)
    {
        Agencia::create([
            'nombre' => $request->nombre
        ]);

        return redirect('/admin/agencias');
    }

    public function update(Request $request, $id)
    {
        Agencia::find($id)->update([
            'nombre' => $request->nombre
        ]);

        return redirect('/admin/agencias');
    }

    public function destroy($id)
    {
        Agencia::find($id)->delete();
        return redirect('/admin/agencias');
    }
}