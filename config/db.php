<?php
/**
 * Configuración de la conexión a la base de datos
 */

$host = 'db'; // Nombre del servicio en docker-compose
$db   = 'solina_db';
$user = 'solina_user';
$pass = 'solina_password';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // echo "Conexión exitosa"; // Descomentar para probar
} catch (\PDOException $e) {
    // En producción no mostrar el error detallado, solo un mensaje amigable
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
