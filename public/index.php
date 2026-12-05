<?php
require_once __DIR__ . '/../config/conexion.php';

$titulo = 'Inicio';
$total = (int) $pdo->query('SELECT COUNT(*) FROM productos')->fetchColumn();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="alert alert-success">
    Conexión realizada correctamente. Productos en la base de datos:
    <strong><?= $total ?></strong>.
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
