@extends('admin.layout')

@section('contenido')

<h2>Panel Administrador</h2>

<div class="row mt-4">

<div class="col-md-4">

<div class="card p-3">

<h4>Menús</h4>

<p>Administrar enlaces del sistema</p>

<a href="/admin/menus" class="btn btn-primary">
Administrar
</a>

</div>

</div>

<div class="col-md-4">

<div class="card p-3">

<h4>SubMenus</h4>

<p>Noticias institucionales</p>

<a href="/admin/submenus" class="btn btn-primary">
Administrar
</a>

</div>

</div>


<div class="col-md-4">

<div class="card p-3">

<h4>Noticias</h4>

<p>Noticias institucionales</p>

<a href="/admin/noticias" class="btn btn-primary">
Administrar
</a>

</div>

</div>


<div class="col-md-4">

<div class="card p-3">

<h4>Documentos</h4>

<p>Archivos internos</p>

<a href="/admin/documentos" class="btn btn-primary">
Administrar
</a>

</div>

</div>

</div>

@endsection