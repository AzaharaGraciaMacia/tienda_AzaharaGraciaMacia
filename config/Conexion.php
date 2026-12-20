<?php

class Conexion
{
    public static function conectar(): PDO
    {
        $c = require __DIR__ . '/credenciales.php';
        $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['db']};charset={$c['charset']}";
        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        try {
            return new PDO($dsn, $c['user'], $c['pass'], $opciones);
        } catch (PDOException $e) {
            error_log("Error de conexión PDO: " . $e->getMessage());
            throw $e;
        }
    }
}