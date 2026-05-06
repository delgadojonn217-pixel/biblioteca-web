<?php
session_start();
session_destroy();

// borrar cookie
setcookie("usuario", "", time() - 3600, "/");

header("Location: login.php");
?>