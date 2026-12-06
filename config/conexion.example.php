<?php
// config/conexion.example.php
// Copie este archivo como conexion.php y complete sus datos locales.
$host = 'localhost';
$baseDatos = 'tecnostock';
$usuario = 'root';   // Valor por defecto de XAMPP
$clave = '';         // Valor por defecto de XAMPP (sin contraseña)

$dsn = "mysql:host=$host;dbname=$baseDatos;charset=utf8mb4";

$opciones = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $usuario, $clave, $opciones);
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    exit('No fue posible conectar con la base de datos.');
}
// Red de seguridad: ningún error sin capturar muestra detalles técnicos
set_exception_handler(function (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    exit('Ocurrió un error inesperado. Intente nuevamente más tarde.');
});