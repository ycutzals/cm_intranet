<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{

   public function index(Request $request)
{
    $menus = Menu::all();

    $menuEdit = null;

    if ($request->has('edit')) {
        $menuEdit = Menu::find($request->edit);
    }

    return view('admin.menus', compact('menus','menuEdit'));
}

    public function store(Request $request)
    {
        Menu::create([
            'nombre' => $request->nombre
        ]);

        return redirect('/admin/menus');
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::find($id);

        $menu->update([
            'nombre' => $request->nombre
        ]);

        return redirect('/admin/menus');
    }

    public function destroy($id)
    {
        Menu::find($id)->delete();

        return redirect('/admin/menus');
    }

}