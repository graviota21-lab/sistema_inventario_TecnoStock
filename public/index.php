<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';
requerir_login();

$titulo = 'Inicio';
$total = (int) $pdo
    ->query('SELECT COUNT(*) FROM productos WHERE estado = 1')
    ->fetchColumn();

require_once __DIR__ . '/../includes/header.php';
?>
<h1 class="h3">
    Bienvenido, <?= htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8') ?>
</h1>
<p class="text-secondary">
    Productos activos en el catálogo: <strong><?= $total ?></strong>
</p>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<a href="producto_nuevo.php" class="btn btn-primary">Registrar producto</a>
