</div> <!-- Cierre del container -->

<footer class="bg-dark text-white mt-5 py-3">
    <div class="container text-center">
        <p class="mb-0">Sistema de Gestión - Casa Cel &copy; <?php echo date('Y'); ?></p>
    </div>
</footer>

<!-- Bootstrap Bundle (incluye Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<!-- Script específico de la página (si existe) -->
<?php
// Detectar qué script cargar según la ubicación
$currentPath = $_SERVER['PHP_SELF'];

if (strpos($currentPath, '/clientes/') !== false) {
    echo '<script src="' . BASE_URL . '/js/clientes.js"></script>';
} elseif (strpos($currentPath, '/proveedores/') !== false) {
    echo '<script src="' . BASE_URL . '/js/proveedores.js"></script>';
} elseif (strpos($currentPath, '/productos/') !== false) {
    echo '<script src="' . BASE_URL . '/js/productos.js"></script>';
} elseif (strpos($currentPath, '/ventas/') !== false) {
    echo '<script src="' . BASE_URL . '/js/ventas.js"></script>';
} elseif (strpos($currentPath, '/compras/') !== false) {
    echo '<script src="' . BASE_URL . '/js/compras.js"></script>';
}
?>
</body>

</html>