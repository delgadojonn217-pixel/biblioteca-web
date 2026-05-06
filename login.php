<?php
session_start();
require_once 'db.php';
$pdo = conectarDB();

$mensaje = "";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);

    // VALIDACIÓN
    if(empty($email) || empty($pass)){
        $mensaje = "Todos los campos son obligatorios";
    } else {

        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email=?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if($user && password_verify($pass, $user['password'])){

            // SESIÓN
            $_SESSION['usuario'] = $user['nombre'];
            $_SESSION['email'] = $user['email'];

            // COOKIE (para la rúbrica)
            setcookie("usuario", $user['nombre'], time() + 3600, "/");

            header("Location: index.php");
            exit;

        } else {
            $mensaje = "Credenciales incorrectas";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>🔐 Login</h2>

<?php if($mensaje): ?>
<div class="alert alert-danger"><?php echo $mensaje; ?></div>
<?php endif; ?>

<form method="POST">
    <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-2" type="password" name="password" placeholder="Contraseña" required>
    <button class="btn btn-primary" name="login">Entrar</button>
</form>

</body>
</html>