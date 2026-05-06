<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}

// Datos
$usuario = $_SESSION['usuario'];
$cookieUsuario = $_COOKIE['usuario'] ?? "No definida";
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

  <!-- BIENVENIDA -->
  <div class="alert alert-info d-flex justify-content-between align-items-center">
    <div>
      👋 Bienvenido <strong><?php echo $usuario; ?></strong><br>
      🍪 Cookie activa: <strong><?php echo $cookieUsuario; ?></strong>
    </div>
    <a href="logout.php" class="btn btn-danger btn-sm">
      <i class="bi bi-box-arrow-right"></i> Cerrar sesión
    </a>
  </div>

  <h2 class="mb-4">📚 Panel del Sistema de Biblioteca</h2>

  <div class="row">

    <!-- USUARIOS -->
    <div class="col-md-3 mb-3">
      <div class="card text-center shadow h-100">
        <div class="card-body">
          <h5 class="card-title">Usuarios</h5>
          <p class="card-text">Administrar usuarios</p>
          <a href="usuarios.php" class="btn btn-primary w-100">Entrar</a>
        </div>
      </div>
    </div>

    <!-- SOCIOS -->
    <div class="col-md-3 mb-3">
      <div class="card text-center shadow h-100">
        <div class="card-body">
          <h5 class="card-title">Socios</h5>
          <p class="card-text">Gestionar socios</p>
          <a href="socios.php" class="btn btn-success w-100">Entrar</a>
        </div>
      </div>
    </div>

    <!-- LIBROS -->
    <div class="col-md-3 mb-3">
      <div class="card text-center shadow h-100">
        <div class="card-body">
          <h5 class="card-title">Libros</h5>
          <p class="card-text">Gestionar libros</p>
          <a href="libros.php" class="btn btn-warning w-100">Entrar</a>
        </div>
      </div>
    </div>

    <!-- PRÉSTAMOS -->
    <div class="col-md-3 mb-3">
      <div class="card text-center shadow h-100">
        <div class="card-body">
          <h5 class="card-title">Préstamos</h5>
          <p class="card-text">Control de préstamos</p>
          <a href="prestamos.php" class="btn btn-danger w-100">Entrar</a>
        </div>
      </div>
    </div>

  </div>

</div>

<script src="./js/bootstrap.bundle.min.js"></script>
</body>
</html>