<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';
requerir_login();

$titulo = 'Inicio';

$total = 0;
$stockBajo = [];
$error = '';

try {
    $total = (int) $pdo
        ->query('SELECT COUNT(*) FROM productos WHERE estado = 1')
        ->fetchColumn();

    $stockBajo = $pdo
        ->query(
            'SELECT codigo, nombre, stock_actual, stock_minimo
             FROM productos
             WHERE estado = 1 AND stock_actual < stock_minimo
             ORDER BY (stock_minimo - stock_actual) DESC, nombre'
        )
        ->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'No fue posible consultar el estado del inventario.';
}

require_once __DIR__ . '/../includes/header.php';
?>
<h1 class="h3">Bienvenido, <?= e($_SESSION['nombre']) ?></h1>
<p class="text-secondary">
    Productos activos en el catálogo: <strong><?= $total ?></strong>
</p>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php elseif ($stockBajo): ?>
    <div class="alert alert-danger">
        <h2 class="h5">
            Atención: <?= count($stockBajo) ?> producto(s) con stock bajo
        </h2>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-3">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th class="text-end">Stock actual</th>
                        <th class="text-end">Stock mínimo</th>
                        <th class="text-end">Faltan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stockBajo as $producto): ?>
                        <tr>
                            <td><?= e($producto['codigo']) ?></td>
                            <td><?= e($producto['nombre']) ?></td>
                            <td class="text-end"><?= (int) $producto['stock_actual'] ?></td>
                            <td class="text-end"><?= (int) $producto['stock_minimo'] ?></td>
                            <td class="text-end">
                                <?= (int) $producto['stock_minimo'] - (int) $producto['stock_actual'] ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <a href="movimientos.php" class="btn btn-sm btn-danger">Registrar entrada</a>
        <a href="productos.php?stock_bajo=1" class="btn btn-sm btn-outline-danger">
            Ver en el listado
        </a>
    </div>
<?php else: ?>
    <div class="alert alert-success">
        Todos los productos activos están sobre su stock mínimo.
    </div>
<?php endif; ?>

<a href="producto_nuevo.php" class="btn btn-primary">Registrar producto</a>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
