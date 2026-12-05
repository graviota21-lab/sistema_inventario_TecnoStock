<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';

if (usuario_autenticado()) {
    header('Location: index.php');
    exit;
}

$error = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $claveIngresada = $_POST['clave'] ?? '';

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || $claveIngresada === '') {
        $error = 'Ingrese un correo válido y su contraseña.';
    } else {
        try {
            $sentencia = $pdo->prepare(
                'SELECT id_usuario, nombre, clave
                 FROM usuarios
                 WHERE correo = :correo AND estado = 1'
            );
            $sentencia->execute([':correo' => $correo]);
            $usuario = $sentencia->fetch();

            if ($usuario && password_verify($claveIngresada, $usuario['clave'])) {
                session_regenerate_id(true);
                $_SESSION['id_usuario'] = (int) $usuario['id_usuario'];
                $_SESSION['nombre'] = $usuario['nombre'];
                header('Location: index.php');
                exit;
            }

            // Mismo mensaje si falla el correo o la clave
            $error = 'Correo o contraseña incorrectos.';
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'No fue posible iniciar sesión. Intente más tarde.';
        }
    }
}

$titulo = 'Iniciar sesión';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="card shadow-sm mx-auto" style="max-width: 420px;">
    <div class="card-body p-4">
        <h1 class="h4 mb-3">Iniciar sesión</h1>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="post" data-validar>
            <div class="mb-3">
                <label for="correo" class="form-label">Correo</label>
                <input type="email" class="form-control" id="correo"
                       name="correo" maxlength="120" required
                       value="<?= htmlspecialchars($correo, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="mb-3">
                <label for="clave" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="clave"
                       name="clave" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Ingresar</button>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
