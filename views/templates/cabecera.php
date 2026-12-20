<?php
// views/templates/cabecera.php
// Parte común de arriba de todas las páginas: <head>, cabecera con logo, menú superior
// y menú lateral de categorías. Deja ABIERTO el <main>, que se cierra en pie.php.
//
// Variables que puede recibir del controlador:
//   $titulo -> texto de la pestaña del navegador (opcional)

use controllers\Utilidades;

$titulo = $titulo ?? 'Inicio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Azahara Gracia Maciá">
    <title><?= Utilidades::textoSeguro($titulo) ?> | Tienda Online</title>

    <!-- Bootstrap 5 (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Estilos propios: van después para poder sobrescribir Bootstrap -->
    <link href="css/estilos.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- ===== CABECERA: logo / título provisional ===== -->
<header class="cabecera bg-dark text-white">
    <div class="container d-flex flex-wrap align-items-center justify-content-between py-3">
        <a href="index.php" class="logo text-white text-decoration-none">
            Tienda<span class="text-warning">Online</span>
        </a>

        <!-- Zona de usuario: de momento estática (más adelante: nombre del usuario y cerrar sesión) -->
        <div class="d-flex align-items-center gap-2">
            <a href="index.php?action=login" class="btn btn-outline-light btn-sm">Iniciar sesión</a>
            <a href="index.php?action=registro" class="btn btn-warning btn-sm">Registrarse</a>
            <a href="index.php?action=carrito" class="btn btn-light btn-sm">
                Carrito <span class="badge bg-dark">0</span> 0,00 €
            </a>
        </div>
    </div>

    <!-- ===== MENÚ SUPERIOR ===== -->
    <nav class="navbar navbar-expand-md navbar-dark bg-secondary">
        <div class="container">
            <!-- Botón que aparece en móvil para desplegar el menú -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#menuSuperior" aria-controls="menuSuperior"
                    aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuSuperior">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=ofertas">Ofertas</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=quienes_somos">Quiénes somos</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=envios">Envíos</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=contacto">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- ===== CUERPO: menú lateral + zona central ===== -->
<div class="container flex-grow-1 my-4">
    <div class="row">

        <!-- MENÚ LATERAL DE CATEGORÍAS (estático provisional; luego vendrá de la BD) -->
        <aside class="col-md-3 mb-4">
            <h2 class="h5">Categorías</h2>
            <div class="list-group menu-categorias">
                <a href="index.php?action=categoria&id=1" class="list-group-item list-group-item-action fw-bold">Ropa</a>
                <a href="index.php?action=categoria&id=4" class="list-group-item list-group-item-action subcategoria">Camisetas</a>
                <a href="index.php?action=categoria&id=5" class="list-group-item list-group-item-action subcategoria">Pantalones</a>

                <a href="index.php?action=categoria&id=2" class="list-group-item list-group-item-action fw-bold">Calzado</a>
                <a href="index.php?action=categoria&id=6" class="list-group-item list-group-item-action subcategoria">Deportivas</a>
                <a href="index.php?action=categoria&id=7" class="list-group-item list-group-item-action subcategoria">Botas</a>

                <a href="index.php?action=categoria&id=3" class="list-group-item list-group-item-action fw-bold">Accesorios</a>
                <a href="index.php?action=categoria&id=8" class="list-group-item list-group-item-action subcategoria">Bolsos</a>
                <a href="index.php?action=categoria&id=9" class="list-group-item list-group-item-action subcategoria">Gorras</a>
            </div>
        </aside>

        <!-- ZONA CENTRAL: aquí se inserta la vista de cada página (se cierra en pie.php) -->
        <main class="col-md-9">
