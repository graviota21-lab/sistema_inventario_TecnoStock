<?php
// includes/funciones.php

// Escapa texto para mostrarlo de forma segura en HTML
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// Lee un campo de texto de $_POST (devuelve '' si falta o no es texto)
function post_texto(string $campo): string
{
    $valor = $_POST[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

// Lee un campo de texto de $_GET (devuelve '' si falta o no es texto)
function get_texto(string $campo): string
{
    $valor = $_GET[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';
}