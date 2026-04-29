<!DOCTYPE html>
<html>

<head>

<title>Login Administrador</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-4">

<div class="card">

<div class="card-header">

Login Administrador

</div>

<div class="card-body">

<form method="POST" action="/login">

@csrf

<input class="form-control mb-3" type="email" name="email" placeholder="Correo">

<input class="form-control mb-3" type="password" name="password" placeholder="Contraseña">

<button class="btn btn-primary w-100">

Ingresar

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>