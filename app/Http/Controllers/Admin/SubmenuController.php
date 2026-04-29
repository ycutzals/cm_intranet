<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Submenu;
use App\Models\Menu;

class SubmenuController extends Controller
{

    public function index(Request $request)
{
    $submenus = Submenu::with('menu')->get();
    $menus = Menu::all();

    $submenuEdit = null;

    if ($request->has('edit')) {
        $submenuEdit = Submenu::find($request->edit);
    }

    return view('admin.submenus', compact('submenus','menus','submenuEdit'));
}

    public function store(Request $request)
    {
        Submenu::create([
            'menu_id' => $request->menu_id,
            'nombre' => $request->nombre,
            'url' => $request->url,
            'nueva_pestana' => $request->nueva_pestana ? 1 : 0
        ]);

        return redirect()->back();
    }

    public function edit($id)
{
    $submenu = Submenu::findOrFail($id);
    $menus = Menu::all();

    return view('admin.submenus_edit', compact('submenu','menus'));
}

public function update(Request $request, $id)
{
    $submenu = Submenu::findOrFail($id);

    $submenu->update([
        'menu_id' => $request->menu_id,
        'nombre' => $request->nombre,
        'url' => $request->url,
        'nueva_pestana' => $request->nueva_pestana ? 1 : 0
    ]);

    return redirect('/admin/submenus');
}

public function destroy($id)
{
    Submenu::destroy($id);
    return redirect('/admin/submenus');
}

}