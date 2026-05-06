<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}

require_once 'db.php';
$pdo = conectarDB();

// MENSAJE
$mensaje = "";

// ELIMINAR
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $pdo->prepare("DELETE FROM socios WHERE id=?")->execute([$id]);
    $mensaje = "<div class='alert alert-danger'>Socio eliminado</div>";
}

// EDITAR
$nombre = "";
$email = "";
$idEditar = "";

if(isset($_GET['editar'])){
    $idEditar = $_GET['editar'];
    $stmt = $pdo->prepare("SELECT * FROM socios WHERE id=?");
    $stmt->execute([$idEditar]);
    $dato = $stmt->fetch();

    if($dato){
        $nombre = $dato['nombre'];
        $email = $dato['email'];
    }
}

// GUARDAR
if(isset($_POST['guardar'])){
    $id = $_POST['id'] ?? "";
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    if($id){
        $pdo->prepare("UPDATE socios SET nombre=?, email=? WHERE id=?")
            ->execute([$nombre, $email, $id]);
        $mensaje = "<div class='alert alert-warning'>Socio actualizado</div>";
    } else {
        $pdo->prepare("INSERT INTO socios(nombre, email) VALUES(?, ?)")
            ->execute([$nombre, $email]);
        $mensaje = "<div class='alert alert-success'>Socio agregado</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Socios</title>
    <link href="./css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include 'menu.php'; ?>

<div class="container mt-4">

<h2>👤 Gestión de Socios</h2>

<?php echo $mensaje; ?>

<!-- FORMULARIO -->
<form method="POST" class="mb-4">

    <input type="hidden" name="id" value="<?php echo $idEditar; ?>">

    <input class="form-control mb-2" type="text" name="nombre" placeholder="Nombre" required value="<?php echo $nombre; ?>">

    <input class="form-control mb-2" type="email" name="email" placeholder="Email" value="<?php echo $email; ?>">

    <button class="btn btn-primary" type="submit" name="guardar">Guardar</button>

</form>

<!-- TABLA -->
<h3>Lista de Socios</h3>

<table class="table table-bordered table-striped">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Email</th>
    <th>Acciones</th>
</tr>

<?php
$datos = $pdo->query("SELECT * FROM socios");

foreach($datos as $row){
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['nombre']}</td>
        <td>{$row['email']}</td>
        <td>
            <a class='btn btn-warning btn-sm' href='socios.php?editar={$row['id']}'>Editar</a>
            <a class='btn btn-danger btn-sm' href='socios.php?eliminar={$row['id']}'>Eliminar</a>
        </td>
    </tr>";
}
?>

</table>

</div>

<script src="./js/bootstrap.bundle.min.js"></script>
</body>
</html>