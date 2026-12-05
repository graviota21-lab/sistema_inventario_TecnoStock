<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';
requerir_login();

$titulo = 'Registrar producto';

// Categorías activas para el select
$categorias = $pdo
    ->query('SELECT id_categoria, nombre FROM categorias WHERE estado = 1 ORDER BY nombre')
    ->fetchAll();
$idsValidos = array_map('intval', array_column($categorias, 'id_categoria'));

$datos = [
    'codigo' => '', 'nombre' => '', 'descripcion' => '',
    'categoria_id' => '', 'precio' => '',
    'stock_actual' => '', 'stock_minimo' => '',
];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = strtoupper(post_texto('codigo'));
    $nombre = post_texto('nombre');
    $descripcion = post_texto('descripcion');
    $categoriaId = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
    $precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);

    $opcionesStock = ['options' => ['min_range' => 0, 'max_range' => 2147483647]];
    $stockActual = filter_input(INPUT_POST, 'stock_actual', FILTER_VALIDATE_INT, $opcionesStock);
    $stockMinimo = filter_input(INPUT_POST, 'stock_minimo', FILTER_VALIDATE_INT, $opcionesStock);

    // Conservar lo escrito para volver a mostrarlo si hay errores
    $datos = [
        'codigo' => $codigo,
        'nombre' => $nombre,
        'descripcion' => $descripcion,
        'categoria_id' => post_texto('categoria_id'),
        'precio' => post_texto('precio'),
        'stock_actual' => post_texto('stock_actual'),
        'stock_minimo' => post_texto('stock_minimo'),
    ];

    if ($codigo === '' || mb_strlen($codigo) > 20 || !preg_match('/^[A-Z0-9-]+$/', $codigo)) {
        $errores[] = 'El código es obligatorio (máximo 20 caracteres: letras, números y guiones).';
    }
    if (mb_strlen($nombre) < 3 || mb_strlen($nombre) > 100) {
        $errores[] = 'El nombre debe tener entre 3 y 100 caracteres.';
    }
    if (mb_strlen($descripcion) > 255) {
        $errores[] = 'La descripción no puede superar los 255 caracteres.';
    }
    if ($categoriaId === false || $categoriaId === null || !in_array($categoriaId, $idsValidos, true)) {
        $errores[] = 'Seleccione una categoría válida.';
    }
    if ($precio === false || $precio === null || $precio < 0 || $precio > 99999999.99) {
        $errores[] = 'El precio debe ser un número igual o mayor que 0.';
    }
    if ($stockActual === false || $stockActual === null) {
        $errores[] = 'El stock actual debe ser un entero igual o mayor que 0.';
    }
    if ($stockMinimo === false || $stockMinimo === null) {
        $errores[] = 'El stock mínimo debe ser un entero igual o mayor que 0.';
    }

    if (!$errores) {
        try {
            $sentencia = $pdo->prepare(
                'INSERT INTO productos
                    (codigo, nombre, descripcion, precio, stock_actual, stock_minimo, id_categoria)
                 VALUES
                    (:codigo, :nombre, :descripcion, :precio, :stock_actual, :stock_minimo, :id_categoria)'
            );
            $sentencia->execute([
                ':codigo' => $codigo,
                ':nombre' => $nombre,
                ':descripcion' => $descripcion !== '' ? $descripcion : null,
                ':precio' => round($precio, 2),
                ':stock_actual' => $stockActual,
                ':stock_minimo' => $stockMinimo,
                ':id_categoria' => $categoriaId,
            ]);
            header('Location: producto_nuevo.php?creado=1');
            exit;
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                $errores[] = 'El código ya existe. Use otro código.';
            } else {
                error_log($e->getMessage());
                $errores[] = 'No fue posible guardar el producto. Intente más tarde.';
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="card shadow-sm mx-auto" style="max-width: 760px;">
    <div class="card-body p-4">
        <h1 class="h3 mb-3">Registrar producto</h1>

        <?php if (isset($_GET['creado'])): ?>
            <div class="alert alert-success">Producto guardado correctamente.</div>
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

        <form action="producto_nuevo.php" method="post">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="codigo" class="form-label">Código</label>
                    <input type="text" class="form-control" id="codigo" name="codigo"
                           maxlength="20" pattern="[A-Za-z0-9\-]+" placeholder="TEC-001"
                           required value="<?= e($datos['codigo']) ?>">
                </div>
                <div class="col-md-8">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre"
                           minlength="3" maxlength="100" required
                           value="<?= e($datos['nombre']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="categoria_id" class="form-label">Categoría</label>
                    <select class="form-select" id="categoria_id" name="categoria_id" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= (int) $categoria['id_categoria'] ?>"
                                <?= (string) $categoria['id_categoria'] === $datos['categoria_id'] ? 'selected' : '' ?>>
                                <?= e($categoria['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="precio" class="form-label">Precio</label>
                    <input type="number" class="form-control" id="precio" name="precio"
                           min="0" step="0.01" required value="<?= e($datos['precio']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="stock_actual" class="form-label">Stock actual</label>
                    <input type="number" class="form-control" id="stock_actual" name="stock_actual"
                           min="0" step="1" required value="<?= e($datos['stock_actual']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="stock_minimo" class="form-label">Stock mínimo</label>
                    <input type="number" class="form-control" id="stock_minimo" name="stock_minimo"
                           min="0" step="1" required value="<?= e($datos['stock_minimo']) ?>">
                </div>
                <div class="col-12">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion"
                              rows="3" maxlength="255"><?= e($datos['descripcion']) ?></textarea>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar producto</button>
                    <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
