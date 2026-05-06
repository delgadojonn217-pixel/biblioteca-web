<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}

require_once 'db.php';
$pdo = conectarDB();

$mensaje = "";

// DEVOLVER LIBRO
if(isset($_GET['devolver'])){
    $id = $_GET['devolver'];

    $stmt = $pdo->prepare("SELECT * FROM prestamos WHERE id=?");
    $stmt->execute([$id]);
    $prestamo = $stmt->fetch();

    if($prestamo && $prestamo['estado'] == 'activo'){

        // actualizar préstamo
        $pdo->prepare("UPDATE prestamos SET estado='devuelto', fecha_devolucion=NOW() WHERE id=?")
            ->execute([$id]);

        // devolver ejemplar
        $pdo->prepare("UPDATE libros SET ejemplares = ejemplares + 1 WHERE id=?")
            ->execute([$prestamo['libro_id']]);

        $mensaje = "<div class='alert alert-success'>Libro devuelto correctamente</div>";
    }
}

// REGISTRAR PRÉSTAMO
if(isset($_POST['guardar'])){
    $socio = $_POST['socio_id'];
    $libro = $_POST['libro_id'];

    $stmt = $pdo->prepare("SELECT ejemplares FROM libros WHERE id=?");
    $stmt->execute([$libro]);
    $dato = $stmt->fetch();

    if($dato && $dato['ejemplares'] > 0){

        // insertar préstamo
        $pdo->prepare("INSERT INTO prestamos(socio_id, libro_id, fecha_prestamo, estado)
                       VALUES(?, ?, NOW(), 'activo')")
            ->execute([$socio, $libro]);

        // descontar libro
        $pdo->prepare("UPDATE libros SET ejemplares = ejemplares - 1 WHERE id=?")
            ->execute([$libro]);

        $mensaje = "<div class='alert alert-success'>Préstamo registrado</div>";

    } else {
        $mensaje = "<div class='alert alert-danger'>No hay ejemplares disponibles</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Préstamos</title>
    <link href="./css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include 'menu.php'; ?>

<div class="container mt-4">

<h2>🔄 Gestión de Préstamos</h2>

<?php echo $mensaje; ?>

<!-- FORMULARIO -->
<form method="POST" class="mb-4">

    <label>Socio:</label>
    <select name="socio_id" class="form-control mb-2" required>
        <option value="">Seleccionar socio</option>
        <?php
        $socios = $pdo->query("SELECT * FROM socios");
        foreach($socios as $s){
            echo "<option value='{$s['id']}'>{$s['nombre']}</option>";
        }
        ?>
    </select>

    <label>Libro:</label>
    <select name="libro_id" class="form-control mb-2" required>
        <option value="">Seleccionar libro</option>
        <?php
        $libros = $pdo->query("SELECT * FROM libros");
        foreach($libros as $l){
            echo "<option value='{$l['id']}'>
                {$l['titulo']} (Disponibles: {$l['ejemplares']})
            </option>";
        }
        ?>
    </select>

    <button class="btn btn-primary" type="submit" name="guardar">Registrar Préstamo</button>

</form>

<!-- TABLA -->
<h3>Lista de Préstamos</h3>

<table class="table table-bordered table-striped">
<tr>
    <th>ID</th>
    <th>Socio</th>
    <th>Libro</th>
    <th>Fecha</th>
    <th>Estado</th>
    <th>Acción</th>
</tr>

<?php
$datos = $pdo->query("
    SELECT p.*, s.nombre as socio, l.titulo as libro
    FROM prestamos p
    JOIN socios s ON p.socio_id = s.id
    JOIN libros l ON p.libro_id = l.id
");

foreach($datos as $row){
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['socio']}</td>
        <td>{$row['libro']}</td>
        <td>{$row['fecha_prestamo']}</td>
        <td>{$row['estado']}</td>
        <td>";

    if($row['estado'] == 'activo'){
        echo "<a class='btn btn-success btn-sm' href='prestamos.php?devolver={$row['id']}'>Devolver</a>";
    } else {
        echo "<span class='text-success'>✔ Devuelto</span>";
    }

    echo "</td></tr>";
}
?>

</table>

</div>

<script src="./js/bootstrap.bundle.min.js"></script>
</body>
</html>