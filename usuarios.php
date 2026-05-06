<?php
//session_start();

//if(!isset($_SESSION['usuario'])){
    //header("Location: login.php");
    //exit;
//}

require_once 'db.php';
$pdo = conectarDB();

// INSERTAR USUARIO
if(isset($_POST['guardar'])){
    $nombre = $_POST['nombre'];
    $email  = $_POST['email'];
    $pwd    = $_POST['pwd'];

    $passwordHash = password_hash($pwd, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $email, $passwordHash]);

        $mensaje = "Usuario agregado correctamente";
    } catch (PDOException $e) {
        $mensaje = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>

    <link href="./css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container mt-4">

<h2>👤 Gestión de Usuarios</h2>

<?php if(isset($mensaje)): ?>
    <div class="alert alert-info"><?php echo $mensaje; ?></div>
<?php endif; ?>

<!-- FORMULARIO -->
<form method="POST" class="mb-4">

    <input class="form-control mb-2" type="text" name="nombre" placeholder="Nombre" required>

    <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>

    <input class="form-control mb-2" type="password" name="pwd" placeholder="Contraseña" required>

    <button class="btn btn-primary" type="submit" name="guardar">Guardar</button>

</form>

<!-- TABLA -->
<h3>Lista de Usuarios</h3>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Email</th>
</tr>

<?php
$usuarios = $pdo->query("SELECT * FROM usuarios");

foreach($usuarios as $u){
    echo "<tr>
        <td>{$u['id']}</td>
        <td>{$u['nombre']}</td>
        <td>{$u['email']}</td>
    </tr>";
}
?>

</table>

</div>

<script src="./js/bootstrap.bundle.min.js"></script>
</body>
</html>