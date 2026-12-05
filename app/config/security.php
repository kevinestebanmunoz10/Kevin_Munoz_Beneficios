<?php

// Funciones para generar, incluir y validar tokens de protección CSRF.
// Crea un token aleatorio por sesión o reutiliza el token ya existente.
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Genera el campo oculto que acompaña a los formularios POST.
function csrf_campo(): string
{
    return '<input type="hidden" name="csrf_token" value="'
        . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8')
        . '">';
}

// Compara de forma segura el token enviado con el token de la sesión.
function csrf_validar(?string $token): bool
{
    return is_string($token)
        && $token !== ''
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}
