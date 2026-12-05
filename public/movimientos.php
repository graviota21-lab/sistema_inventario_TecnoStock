<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';
requerir_login();

$titulo = 'Movimientos';

// Solo productos activos pueden recibir movimientos
$productos = $pdo
    ->query('SELECT id_producto, codigo, nombre, stock_actual
             FROM productos WHERE estado = 1 ORDER BY nombre')
    ->fetchAll();

$datos = ['producto_id' => '', 'tipo' => '', 'cantidad' => '', 'observacion' => ''];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productoId = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);
    $tipo = post_texto('tipo');
    $cantidad = filter_input(
        INPUT_POST,
        'cantidad',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 1000000]]
    );
    $observacion = post_texto('observacion');

    // Conservar lo escrito si hay errores
    $datos = [
        'producto_id' => post_texto('producto_id'),
        'tipo' => $tipo,
        'cantidad' => post_texto('cantidad'),
        'observacion' => $observacion,
    ];

    if (!$productoId) {
        $errores[] = 'Seleccione un producto.';
    }
    if (!in_array($tipo, ['ENTRADA', 'SALIDA'], true)) {
        $errores[] = 'Seleccione el tipo de movimiento.';
    }
    if ($cantidad === false || $cantidad === null) {
        $errores[] = 'La cantidad debe ser un entero mayor que 0 (máximo 1.000.000).';
    }
    if (mb_strlen($observacion) > 255) {
        $errores[] = 'La observación no puede superar los 255 caracteres.';
    }

    if (!$errores) {
        try {
            $pdo->beginTransaction();

            // FOR UPDATE bloquea la fila hasta terminar la transacción
            $sentencia = $pdo->prepare(
                'SELECT stock_actual, stock_minimo, estado
                 FROM productos
                 WHERE id_producto = :id
                 FOR UPDATE'
            );
            $sentencia->execute([':id' => $productoId]);
            $producto = $sentencia->fetch();

            if (!$producto || (int) $producto['estado'] !== 1) {
                $pdo->rollBack();
                $errores[] = 'El producto seleccionado no existe o está inactivo.';
            } else {
                $stock = (int) $producto['stock_actual'];

                if ($tipo === 'SALIDA' && $cantidad > $stock) {
                    // RN-04: una salida no puede dejar el stock bajo cero
                    $pdo->rollBack();
                    $errores[] = "Stock insuficiente. Disponible: $stock.";
                } elseif ($tipo === 'ENTRADA' && $stock + $cantidad > 2147483647) {
                    $pdo->rollBack();
                    $errores[] = 'La entrada supera el stock máximo permitido.';
                } else {
                    $nuevoStock = $tipo === 'ENTRADA' ? $stock + $cantidad : $stock - $cantidad;

                    $insertar = $pdo->prepare(
                        'INSERT INTO movimientos
                            (tipo, cantidad, observacion, id_producto, id_usuario)
                         VALUES
                            (:tipo, :cantidad, :observacion, :id_producto, :id_usuario)'
                    );
                    $insertar->execute([
                        ':tipo' => $tipo,
                        ':cantidad' => $cantidad,
                        ':observacion' => $observacion !== '' ? $observacion : null,
                        ':id_producto' => $productoId,
                        ':id_usuario' => (int) $_SESSION['id_usuario'],
                    ]);

                    $actualizar = $pdo->prepare(
                        'UPDATE productos SET stock_actual = :stock WHERE id_producto = :id'
                    );
                    $actualizar->execute([':stock' => $nuevoStock, ':id' => $productoId]);

                    $pdo->commit();
$bajo = $nuevoStock < (int) $producto['stock_minimo'];
header('Location: movimientos.php?registrado=1' . ($bajo ? '&bajo=1' : ''));
exit;
                }
            }
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($e->getMessage());
            $errores[] = 'No fue posible registrar el movimiento. Intente más tarde.';
        }
    }
}

// Historial: últimos 20 movimientos
$movimientos = [];
try {
    $movimientos = $pdo
        ->query(
            'SELECT m.fecha_hora, m.tipo, m.cantidad, m.observacion,
                    p.codigo, p.nombre AS producto, u.nombre AS usuario
             FROM movimientos m
             INNER JOIN productos p ON p.id_producto = m.id_producto
             INNER JOIN usuarios u ON u.id_usuario = m.id_usuario
             ORDER BY m.fecha_hora DESC, m.id_movimiento DESC
             LIMIT 20'
        )
        ->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
}

require_once __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-3">Movimientos de inventario</h1>

<?php if (isset($_GET['registrado'])): ?>
    <div class="alert alert-success">Movimiento registrado y stock actualizado.</div>
<?php endif; ?>
<?php if (isset($_GET['bajo'])): ?>
    <div class="alert alert-warning">
        <strong>Atención:</strong> el producto quedó con stock por debajo de su mínimo.
        Considere registrar una entrada.
    </div>
<?php endif; ?>

<?php if ($errores): ?>
    <div class="alert alert-danger">
        <strong>Revise los datos:</strong>
        <ul class="mb-0">
            <?php foreach ($errores as $mensaje): ?>
                <li><?= e($mensaje) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <h2 class="h5 mb-3">Registrar entrada o salida</h2>
        <form action="movimientos.php" method="post" data-validar>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="producto_id" class="form-label">Producto</label>
                    <select class="form-select" id="producto_id" name="producto_id" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($productos as $producto): ?>
                            <option value="<?= (int) $producto['id_producto'] ?>" data-stock="<?= (int) $producto['stock_actual'] ?>"
                                <?= (string) $producto['id_producto'] === $datos['producto_id'] ? 'selected' : '' ?>>
                                <?= e($producto['codigo'] . ' · ' . $producto['nombre']
                                    . ' (stock: ' . (int) $producto['stock_actual'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="tipo" class="form-label">Tipo</label>
                    <select class="form-select" id="tipo" name="tipo" required>
                        <option value="">Seleccione...</option>
                        <option value="ENTRADA" <?= $datos['tipo'] === 'ENTRADA' ? 'selected' : '' ?>>Entrada</option>
                        <option value="SALIDA" <?= $datos['tipo'] === 'SALIDA' ? 'selected' : '' ?>>Salida</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="cantidad" class="form-label">Cantidad</label>
                    <input type="number" class="form-control" id="cantidad" name="cantidad"
                           min="1" max="1000000" step="1" required
                           value="<?= e($datos['cantidad']) ?>">
                </div>
                <div class="col-12">
                    <label for="observacion" class="form-label">Observación (opcional)</label>
                    <input type="text" class="form-control" id="observacion" name="observacion"
                           maxlength="255" value="<?= e($datos['observacion']) ?>">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Registrar movimiento</button>
                </div>
            </div>
        </form>
    </div>
</div>

<h2 class="h5">Últimos movimientos</h2>
<div class="table-responsive">
    <table class="table table-striped align-middle bg-white shadow-sm">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Producto</th>
                <th>Tipo</th>
                <th class="text-end">Cantidad</th>
                <th>Usuario</th>
                <th>Observación</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$movimientos): ?>
                <tr>
                    <td colspan="6" class="text-center text-secondary py-4">
                        Aún no hay movimientos registrados.
                    </td>
                </tr>
            <?php endif; ?>
            <?php foreach ($movimientos as $mov): ?>
                <tr>
                    <td class="text-nowrap"><?= e(date('d-m-Y H:i', strtotime($mov['fecha_hora']))) ?></td>
                    <td><?= e($mov['codigo'] . ' · ' . $mov['producto']) ?></td>
                    <td>
                        <?php if ($mov['tipo'] === 'ENTRADA'): ?>
                            <span class="badge text-bg-success">Entrada</span>
                        <?php else: ?>
                            <span class="badge text-bg-warning">Salida</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <?= $mov['tipo'] === 'ENTRADA' ? '+' : '-' ?><?= (int) $mov['cantidad'] ?>
                    </td>
                    <td><?= e($mov['usuario']) ?></td>
                    <td><?= e($mov['observacion']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
