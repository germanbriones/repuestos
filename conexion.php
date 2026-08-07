<?php
$host = 'ep-broad-mouse-ays9y53u-pooler.c-5.us-east-2.aws.neon.tech';
$db   = 'neondb';
$user = 'neondb_owner';
$pass = 'npg_x8seYDwvco7u'; // Haz clic en "Show password" en la ventana de Neon si no la tienes anotada
$port = "5432";

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$db;sslmode=require";
    $conexion = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo "¡Conexión exitosa a Neon!";
} catch (\PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>