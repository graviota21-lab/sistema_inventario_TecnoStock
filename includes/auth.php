<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function usuario_autenticado(): bool
{
    return isset($_SESSION['id_usuario']);
}

// Llamar al inicio de cada página que requiera sesión
function requerir_login(): void
{
    if (!usuario_autenticado()) {
        header('Location: login.php');
        exit;
    }
}
