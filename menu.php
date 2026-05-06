<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">

    <a class="navbar-brand" href="index.php">📚 Biblioteca</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menuNav">

      <div class="navbar-nav">
        <a class="nav-link" href="usuarios.php">Usuarios</a>
        <a class="nav-link" href="socios.php">Socios</a>
        <a class="nav-link" href="libros.php">Libros</a>
        <a class="nav-link" href="prestamos.php">Préstamos</a>
      </div>

      <div class="ms-auto navbar-nav">
        <?php if(isset($_SESSION['usuario'])): ?>
          <span class="nav-link text-light">
            👤 <?php echo $_SESSION['usuario']; ?>
          </span>
          <a class="nav-link text-danger" href="logout.php">Salir</a>
        <?php else: ?>
          <a class="nav-link" href="login.php">Login</a>
        <?php endif; ?>
      </div>

    </div>
  </div>
</nav>