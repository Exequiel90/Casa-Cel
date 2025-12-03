// js/ventas.js
document.addEventListener('DOMContentLoaded', function () {
    console.log('ventas.js cargado');

    const productosContainer = document.getElementById('productos-container');
    const template = document.getElementById('producto-template');
    const agregarBtn = document.getElementById('agregar-producto');
    const totalInput = document.getElementById('total-venta');

    // Debug
    console.log('Botón ventas:', agregarBtn);
    console.log('Container ventas:', productosContainer);
    console.log('Template ventas:', template);

    if (!agregarBtn || !productosContainer || !template) {
        console.error('Elementos necesarios no encontrados en ventas');
        return;
    }

    // Agregar producto
    agregarBtn.addEventListener('click', function () {
        console.log('Agregando producto a venta...');
        const clone = template.content.cloneNode(true);
        productosContainer.appendChild(clone);
        actualizarTotal();

        // Agregar eventos al nuevo producto
        const nuevoProducto = productosContainer.lastElementChild;
        agregarEventosProducto(nuevoProducto);
    });

    function agregarEventosProducto(productoItem) {
        const select = productoItem.querySelector('.producto-select');
        const cantidad = productoItem.querySelector('.cantidad');
        const precioInput = productoItem.querySelector('.precio');
        const eliminarBtn = productoItem.querySelector('.quitar-producto');

        // Cuando cambia el producto
        select.addEventListener('change', function () {
            if (this.value) {
                const precio = this.options[this.selectedIndex].getAttribute('data-precio');
                precioInput.value = '$' + parseFloat(precio).toFixed(2);
            } else {
                precioInput.value = '';
            }
            actualizarTotal();
        });

        // Cuando cambia la cantidad
        cantidad.addEventListener('input', actualizarTotal);

        // Eliminar producto
        eliminarBtn.addEventListener('click', function () {
            this.closest('.producto-item').remove();
            actualizarTotal();
        });
    }

    function actualizarTotal() {
        let total = 0;

        document.querySelectorAll('.producto-item').forEach(item => {
            const select = item.querySelector('.producto-select');
            const cantidad = item.querySelector('.cantidad').value || 0;

            if (select && select.value) {
                const precio = select.options[select.selectedIndex].getAttribute('data-precio') || 0;
                total += parseFloat(cantidad) * parseFloat(precio);
            }
        });

        totalInput.value = '$' + total.toFixed(2);
    }

    // Agregar producto inicial
    setTimeout(() => {
        agregarBtn.click();
    }, 100);
});