<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inicio - Biblioteca</title>

  <link href="./css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>

<?php include 'menu.php'; ?>

<div class="container mt-4">

  <h2 class="mb-4">📚 Bienvenido al Sistema de Biblioteca</h2>

  <div class="row">

    <!-- USUARIOS -->
    <div class="col-md-3 mb-3">
      <div class="card text-center shadow">
        <div class="card-body">
          <h5 class="card-title">Usuarios</h5>
          <p class="card-text">Administrar usuarios</p>
          <a href="usuarios.php" class="btn btn-primary">Entrar</a>
        </div>
      </div>
    </div>

    <!-- SOCIOS -->
    <div class="col-md-3 mb-3">
      <div class="card text-center shadow">
        <div class="card-body">
          <h5 class="card-title">Socios</h5>
          <p class="card-text">Gestionar socios</p>
          <a href="socios.php" class="btn btn-success">Entrar</a>
        </div>
      </div>
    </div>

    <!-- LIBROS -->
    <div class="col-md-3 mb-3">
      <div class="card text-center shadow">
        <div class="card-body">
          <h5 class="card-title">Libros</h5>
          <p class="card-text">Gestionar libros</p>
          <a href="libros.php" class="btn btn-warning">Entrar</a>
        </div>
      </div>
    </div>

    <!-- PRÉSTAMOS -->
    <div class="col-md-3 mb-3">
      <div class="card text-center shadow">
        <div class="card-body">
          <h5 class="card-title">Préstamos</h5>
          <p class="card-text">Control de préstamos</p>
          <a href="prestamos.php" class="btn btn-danger">Entrar</a>
        </div>
      </div>
    </div>

  </div>

</div>

<script src="./js/bootstrap.bundle.min.js"></script>
</body>
</html>