<?php
// views/templates/pie.php
// Parte común de abajo de todas las páginas: cierra lo que abrió cabecera.php
// (<main>, la fila y el contenedor) y muestra el pie de página.
?>
        </main>

    </div><!-- /.row -->
</div><!-- /.container -->

<!-- ===== PIE DE PÁGINA ===== -->
<footer class="pie bg-dark text-white-50 pt-4 mt-auto">
    <div class="container">
        <div class="row">

            <div class="col-md-4 mb-3">
                <h2 class="h6 text-white">Tienda Online</h2>
                <p class="small mb-0">Ropa, calzado y accesorios con envío a toda España.</p>
            </div>

            <div class="col-md-4 mb-3">
                <h2 class="h6 text-white">Información</h2>
                <ul class="list-unstyled small mb-0">
                    <li><a href="index.php?action=quienes_somos">Quiénes somos</a></li>
                    <li><a href="index.php?action=envios">Envíos</a></li>
                    <li><a href="index.php?action=devoluciones">Devoluciones y garantía</a></li>
                    <li><a href="index.php?action=condiciones">Condiciones generales</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-3">
                <h2 class="h6 text-white">Contacto</h2>
                <ul class="list-unstyled small mb-0">
                    <li>Correo: info@tiendaonline.es</li>
                    <li>Teléfono: 900 000 000</li>
                    <li>Horario: L-V de 9:00 a 18:00</li>
                </ul>
            </div>

        </div>

        <!-- date('Y') pone el año actual: no hay que cambiarlo cada año -->
        <p class="text-center small border-top border-secondary py-3 mb-0">
            &copy; <?= date('Y') ?> Azahara Gracia Maciá · Tienda Online · Práctica final DWES
        </p>
    </div>
</footer>

<!-- JavaScript de Bootstrap: necesario para el botón del menú en móvil -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
