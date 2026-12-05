<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';
requerir_login();

// Una acción que modifica datos solo se acepta por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$accion = $_POST['accion'] ?? '';

if (!$id || !in_array($accion, ['desactivar', 'reactivar'], true)) {
    http_response_code(422);
    exit('Solicitud inválida. <a href="productos.php">Volver</a>');
}

$estado = $accion === 'reactivar' ? 1 : 0;

try {
    $sentencia = $pdo->prepare('UPDATE productos SET estado = :estado WHERE id_producto = :id');
    $sentencia->execute([':estado' => $estado, ':id' => $id]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('No fue posible actualizar el producto. <a href="productos.php">Volver</a>');
}

header('Location: productos.php?' . ($estado === 1 ? 'reactivado' : 'desactivado') . '=1');
exit;