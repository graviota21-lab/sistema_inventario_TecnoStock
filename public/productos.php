<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';
requerir_login();

$titulo = 'Productos';

$mensajes = [
    'creado' => 'Producto guardado correctamente.',
    'editado' => 'Producto actualizado correctamente.',
    'desactivado' => 'Producto desactivado. Ya no aparece en el listado de activos.',
    'reactivado' => 'Producto reactivado.',
];
$aviso = '';
foreach ($mensajes as $clave => $texto) {
    if (isset($_GET[$clave])) {
        $aviso = $texto;
        break;
    }
}

// Criterios de búsqueda
$q = get_texto('q');
$categoriaFiltro = filter_input(INPUT_GET, 'categoria', FILTER_VALIDATE_INT);
$mostrarInactivos = isset($_GET['inactivos']);
$soloStockBajo = isset($_GET['stock_bajo']);

$categorias = $pdo
    ->query('SELECT id_categoria, nombre FROM categorias WHERE estado = 1 ORDER BY nombre')
    ->fetchAll();

// Se arma la consulta según los filtros usados
$sql = 'SELECT p.id_producto, p.codigo, p.nombre, c.nombre AS categoria,
               p.precio, p.stock_actual, p.stock_minimo, p.estado
        FROM productos p
        INNER JOIN categorias c ON c.id_categoria = p.id_categoria';
$condiciones = [];
$parametros = [];

if (!$mostrarInactivos) {
    $condiciones[] = 'p.estado = 1';
}
if ($soloStockBajo) {
    $condiciones[] = 'p.stock_actual < p.stock_minimo';
}
if ($q !== '') {
    // Se escapan % y _ para que se busquen como texto normal
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $condiciones[] = '(p.nombre LIKE :q_nombre OR p.codigo LIKE :q_codigo)';
    $parametros[':q_nombre'] = $like;
    $parametros[':q_codigo'] = $like;
}
if ($categoriaFiltro) {
    $condiciones[] = 'p.id_categoria = :categoria';
    $parametros[':categoria'] = $categoriaFiltro;
}
if ($condiciones) {
    $sql .= ' WHERE ' . implode(' AND ', $condiciones);
}
$sql .= ' ORDER BY p.nombre';

$error = '';
$productos = [];
try {
    $sentencia = $pdo->prepare($sql);
    $sentencia->execute($parametros);
    $productos = $sentencia->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'No fue posible consultar los productos. Intente más tarde.';
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Productos</h1>
    <a href="producto_nuevo.php" class="btn btn-primary">Registrar producto</a>
</div>

<?php if ($aviso !== ''): ?>
    <div class="alert alert-success"><?= e($aviso) ?></div>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<form action="productos.php" method="get" class="card card-body shadow-sm mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="q" class="form-label">Nombre o código</label>
            <input type="text" class="form-control" id="q" name="q"
                   maxlength="100" value="<?= e($q) ?>">
        </div>
        <div class="col-md-3">
            <label for="categoria" class="form-label">Categoría</label>
            <select class="form-select" id="categoria" name="categoria">
                <option value="">Todas</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?= (int) $categoria['id_categoria'] ?>"
                        <?= (string) $categoria['id_categoria'] === (string) $categoriaFiltro ? 'selected' : '' ?>>
                        <?= e($categoria['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="inactivos"
                       name="inactivos" value="1" <?= $mostrarInactivos ? 'checked' : '' ?>>
                <label class="form-check-label" for="inactivos">Ver inactivos</label>
            </div>
            <div class="form-check">
    <input class="form-check-input" type="checkbox" id="stock_bajo"
           name="stock_bajo" value="1" <?= $soloStockBajo ? 'checked' : '' ?>>
    <label class="form-check-label" for="stock_bajo">Solo stock bajo</label>
</div>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Buscar</button>
            <a href="productos.php" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </div>
</form>

<p class="text-secondary"><?= count($productos) ?> producto(s) encontrado(s)</p>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle bg-white shadow-sm">
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th class="text-end">Precio</th>
                <th class="text-end">Stock</th>
                <th>Estado</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$productos): ?>
                <tr>
                    <td colspan="7" class="text-center text-secondary py-4">
                        No se encontraron productos.
                    </td>
                </tr>
            <?php endif; ?>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?= e($producto['codigo']) ?></td>
                    <td><?= e($producto['nombre']) ?></td>
                    <td><?= e($producto['categoria']) ?></td>
                    <td class="text-end">$<?= number_format((float) $producto['precio'], 0, ',', '.') ?></td>
                    <td class="text-end"><?= (int) $producto['stock_actual'] ?></td>
                    <td>
                        <?php if ((int) $producto['estado'] === 0): ?>
                            <span class="badge text-bg-secondary">Inactivo</span>
                        <?php elseif ((int) $producto['stock_actual'] < (int) $producto['stock_minimo']): ?>
                            <span class="badge text-bg-danger">Stock bajo</span>
                        <?php else: ?>
                            <span class="badge text-bg-success">Disponible</span>
                        <?php endif; ?>
                    
                    </td>
                    <td class="text-end text-nowrap">
    <?php $activo = (int) $producto['estado'] === 1; ?>
    <a href="producto_editar.php?id=<?= (int) $producto['id_producto'] ?>"
       class="btn btn-sm btn-outline-primary">Editar</a>
    <form action="producto_estado.php" method="post" class="d-inline"
          onsubmit="return confirm('<?= $activo ? '¿Desactivar este producto?' : '¿Reactivar este producto?' ?>');">
        <input type="hidden" name="id" value="<?= (int) $producto['id_producto'] ?>">
        <input type="hidden" name="accion" value="<?= $activo ? 'desactivar' : 'reactivar' ?>">
        <button type="submit"
                class="btn btn-sm <?= $activo ? 'btn-outline-danger' : 'btn-outline-success' ?>">
            <?= $activo ? 'Desactivar' : 'Reactivar' ?>
        </button>
    </form>
</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
