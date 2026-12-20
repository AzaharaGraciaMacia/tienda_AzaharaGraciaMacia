<?php

namespace controllers;

class appController
{
    public function index(): void
    {
        $titulo = 'Inicio';

        // PROVISIONAL: productos de ejemplo escritos a mano (los mismos del script SQL).
        // Cuando esté hecho el modelo, esta lista se sustituirá por una consulta,
        // por ejemplo: $productos = $this->modelo->obtenerDestacados();
        $productos = [
            ['codigo' => 'CAM-001', 'nombre' => 'Camiseta básica blanca', 'descripcion' => 'Camiseta de algodón 100%, corte clásico.', 'precio' => 12.99, 'categoria' => 'Camisetas'],
            ['codigo' => 'PAN-001', 'nombre' => 'Vaquero slim', 'descripcion' => 'Pantalón vaquero de corte slim.', 'precio' => 39.95, 'categoria' => 'Pantalones'],
            ['codigo' => 'DEP-001', 'nombre' => 'Deportiva running', 'descripcion' => 'Zapatilla ligera para correr.', 'precio' => 59.99, 'categoria' => 'Deportivas'],
            ['codigo' => 'BOT-001', 'nombre' => 'Bota de piel', 'descripcion' => 'Bota de piel con suela de goma.', 'precio' => 89.00, 'categoria' => 'Botas'],
            ['codigo' => 'BOL-001', 'nombre' => 'Bolso bandolera', 'descripcion' => 'Bolso de bandolera con varios bolsillos.', 'precio' => 29.95, 'categoria' => 'Bolsos'],
            ['codigo' => 'GOR-001', 'nombre' => 'Gorra clásica', 'descripcion' => 'Gorra ajustable de algodón.', 'precio' => 9.99, 'categoria' => 'Gorras'],
        ];

        require __DIR__ . '/../views/templates/cabecera.php';
        require __DIR__ . '/../views/home.php';
        require __DIR__ . '/../views/templates/pie.php';
    }
}