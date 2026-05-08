<?php
$host = 'localhost';
$db   = 'gimnasio';
$user = 'root';
$pass = ''; // Cambiar si es necesario
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=3307;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // throw new \PDOException($e->getMessage(), (int)$e->getCode());
     die("Error de conexión a la base de datos.".$e->getMessage().".d hdfghdg.....");
}
?>
