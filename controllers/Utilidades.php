<?php

namespace controllers;

class Utilidades
{
    public static function textoSeguro($texto): string
    {
        return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
    }

// Devuelve el token de la sesión (lo crea la primera vez)
    public static function tokenCsrf(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

// Escribe el campo oculto para ponerlo dentro de cada <form method="post">
    public static function campoCsrf(): string
    {
        return '<input type="hidden" name="csrf" value="' . self::tokenCsrf() . '">';
    }
}