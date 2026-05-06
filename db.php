<?php

function conectarDB() {
    $host = "localhost";
    $port = "3307"; // 🔥 IMPORTANTE (tu MySQL usa este puerto)
    $db   = "biblioteca_db"; // usa la BD que ya creaste
    $user = "root"; // más seguro para tu práctica
    $pass = ""; // sin contraseña
    $charset = "utf8mb4";

    // DSN con puerto incluido
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
}

?>