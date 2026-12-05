<?php
// includes/header.php
$titulo = $titulo ?? 'TecnoStock';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?> | TecnoStock</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">TecnoStock</a>
        <?php if (isset($_SESSION['nombre'])): ?>
            <div class="me-auto ms-3 d-flex gap-3">
                <a class="nav-link text-white" href="productos.php">Productos</a>
                <a class="nav-link text-white" href="producto_nuevo.php">Nuevo producto</a>
                <a class="nav-link text-white" href="movimientos.php">Movimientos</a>
            </div>
            <div class="d-flex align-items-center gap-3 text-white">
                <span><?= htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8') ?></span>
                <a class="btn btn-outline-light btn-sm" href="logout.php">Salir</a>
            </div>
        <?php endif; ?>
    </div>
</nav>
<main class="container py-4">
