<?php
// views/home.php
// Zona central de la página de inicio: el escaparate de la tienda.
//
// Variables que recibe del controlador:
//   $productos -> array de productos (cada uno: codigo, nombre, descripcion, precio, categoria)

use controllers\Utilidades;
?>
<h1 class="h3 mb-3">Productos destacados</h1>

<div class="alert alert-info">
    Estamos preparando nuestro catálogo. ¡Muy pronto podrás comprar todos estos productos!
</div>

<?php if (!empty($productos)) { ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
        <?php foreach ($productos as $producto) { ?>
            <div class="col">
                <div class="card h-100">
                    <!-- Imagen provisional: más adelante será la foto del producto (carpeta uploads/) -->
                    <div class="producto-imagen card-img-top">Sin imagen</div>

                    <div class="card-body">
                        <span class="badge bg-secondary mb-2"><?= Utilidades::textoSeguro($producto['categoria']) ?></span>
                        <h2 class="card-title h6"><?= Utilidades::textoSeguro($producto['nombre']) ?></h2>
                        <p class="card-text small text-muted"><?= Utilidades::textoSeguro($producto['descripcion']) ?></p>
                    </div>

                    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                        <!-- number_format: 2 decimales, coma decimal y punto de miles (formato español) -->
                        <span class="fw-bold"><?= number_format((float)$producto['precio'], 2, ',', '.') ?> €</span>
                        <!-- Desactivado hasta que esté hecho el carrito -->
                        <button type="button" class="btn btn-warning btn-sm" disabled>Añadir al carrito</button>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } else { ?>
    <p>Todavía no hay productos disponibles.</p>
<?php } ?>
