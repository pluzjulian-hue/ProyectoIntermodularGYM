<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = file_get_contents('c:\Users\Pablo\Gestion de gimnasio y membresia\database.sql');
    
    // El script contiene múltiples sentencias, PDO::exec solo puede ejecutar una a la vez si no se habilita emulación o se separan.
    // Usaremos exec pero separando por punto y coma si es necesario, o simplemente cargando el archivo.
    // En MySQL, se pueden ejecutar varias sentencias juntas si están separadas por ;
    
    $pdo->exec($sql);
    echo "Base de datos creada y poblada con éxito.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
