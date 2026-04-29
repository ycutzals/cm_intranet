<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

public function login()
{
return view('auth.login');
}

public function autenticar(Request $request)
{

$credenciales = $request->only('email','password');

if(Auth::attempt($credenciales)){

return redirect('/admin');

}

return back()->with('error','Credenciales incorrectas');

}

public function logout()
{

Auth::logout();

return redirect('/login');

}

}