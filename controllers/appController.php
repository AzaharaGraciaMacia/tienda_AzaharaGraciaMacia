<?php

namespace controllers;

class appController
{
    public function index(): void
    {
        $titulo = 'Inicio';
        require __DIR__ . '/../views/templates/cabecera.php';
        require __DIR__ . '/../views/home.php';
        require __DIR__ . '/../views/templates/pie.php';
    }
}