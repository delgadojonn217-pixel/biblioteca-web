<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}

require_once 'db.php';
$pdo = conectarDB();

$mensaje = "";

// ELIMINAR
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $pdo->prepare("DELETE FROM libros WHERE id=?")->execute([$id]);
    $mensaje = "<div class='alert alert-danger'>Libro eliminado</div>";
}

// EDITAR
$titulo = "";
$autor = "";
$editorial = "";
$anio = "";
$isbn = "";
$ejemplares = "";
$idEditar = "";

if(isset($_GET['editar'])){
    $idEditar = $_GET['editar'];
    $stmt = $pdo->prepare("SELECT * FROM libros WHERE id=?");
    $stmt->execute([$idEditar]);
    $dato = $stmt->fetch();

    if($dato){
        $titulo = $dato['titulo'];
        $autor = $dato['autor'];
        $editorial = $dato['editorial'];
        $anio = $dato['anio'];
        $isbn = $dato['isbn'];
        $ejemplares = $dato['ejemplares'];
    }
}

// GUARDAR
if(isset($_POST['guardar'])){
    $id = $_POST['id'] ?? "";
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $editorial = $_POST['editorial'];
    $anio = $_POST['anio'];
    $isbn = $_POST['isbn'];
    $ejemplares = $_POST['ejemplares'];

    if($id){
        $pdo->prepare("UPDATE libros SET titulo=?, autor=?, editorial=?, anio=?, isbn=?, ejemplares=? WHERE id=?")
            ->execute([$titulo, $autor, $editorial, $anio, $isbn, $ejemplares, $id]);
        $mensaje = "<div class='alert alert-warning'>Libro actualizado</div>";
    } else {
        $pdo->prepare("INSERT INTO libros(titulo, autor, editorial, anio, isbn, ejemplares) VALUES(?,?,?,?,?,?)")
            ->execute([$titulo, $autor, $editorial, $anio, $isbn, $ejemplares]);
        $mensaje = "<div class='alert alert-success'>Libro agregado</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libros</title>
    <link href="./css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include 'menu.php'; ?>

<div class="container mt-4">

<h2>📚 Gestión de Libros</h2>

<?php echo $mensaje; ?>

<!-- FORMULARIO -->
<form method="POST" class="mb-4">

    <input type="hidden" name="id" value="<?php echo $idEditar; ?>">

    <input class="form-control mb-2" type="text" name="titulo" placeholder="Título" required value="<?php echo $titulo; ?>">

    <input class="form-control mb-2" type="text" name="autor" placeholder="Autor" value="<?php echo $autor; ?>">

    <input class="form-control mb-2" type="text" name="editorial" placeholder="Editorial" value="<?php echo $editorial; ?>">

    <input class="form-control mb-2" type="number" name="anio" placeholder="Año" value="<?php echo $anio; ?>">

    <input class="form-control mb-2" type="text" name="isbn" placeholder="ISBN" value="<?php echo $isbn; ?>">

    <input class="form-control mb-2" type="number" name="ejemplares" placeholder="Ejemplares" value="<?php echo $ejemplares; ?>">

    <button class="btn btn-primary" type="submit" name="guardar">Guardar</button>

</form>

<!-- TABLA -->
<h3>Lista de Libros</h3>

<table class="table table-striped table-bordered">
<tr>
    <th>ID</th>
    <th>Título</th>
    <th>Autor</th>
    <th>Editorial</th>
    <th>Año</th>
    <th>ISBN</th>
    <th>Ejemplares</th>
    <th>Acciones</th>
</tr>

<?php
$datos = $pdo->query("SELECT * FROM libros");

foreach($datos as $row){
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['titulo']}</td>
        <td>{$row['autor']}</td>
        <td>{$row['editorial']}</td>
        <td>{$row['anio']}</td>
        <td>{$row['isbn']}</td>
        <td>{$row['ejemplares']}</td>
        <td>
            <a class='btn btn-warning btn-sm' href='libros.php?editar={$row['id']}'>Editar</a>
            <a class='btn btn-danger btn-sm' href='libros.php?eliminar={$row['id']}'>Eliminar</a>
        </td>
    </tr>";
}
?>

</table>

</div>

<script src="./js/bootstrap.bundle.min.js"></script>
</body>
</html>