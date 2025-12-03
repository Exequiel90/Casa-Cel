// js/compras.js - VERSIÓN MEJORADA
document.addEventListener('DOMContentLoaded', function () {
    console.log('compras.js cargado');

    const BASE_PATH = window.location.origin + '/casa_cel';
    const agregarBtn = document.getElementById('agregar-producto');
    const productosContainer = document.getElementById('productos-container');
    const template = document.getElementById('template-producto');
    const totalSpan = document.getElementById('total-compra');
    const totalHidden = document.getElementById('total-hidden');
    const guardarProductoBtn = document.getElementById('guardarProductoRapido');

    // Función para mostrar mensajes
    function mostrarMensaje(mensaje, tipo = 'success') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${tipo} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
        alertDiv.style.zIndex = '9999';
        alertDiv.innerHTML = `
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alertDiv);
        setTimeout(() => alertDiv.remove(), 3000);
    }

    // Agregar producto a la compra
    agregarBtn.addEventListener('click', function () {
        const clone = template.content.cloneNode(true);
        productosContainer.appendChild(clone);
        actualizarTotal();

        const nuevoProducto = productosContainer.lastElementChild;
        agregarEventosProducto(nuevoProducto);
    });

    function agregarEventosProducto(productoRow) {
        const select = productoRow.querySelector('.producto-select');
        const cantidad = productoRow.querySelector('.cantidad');
        const precio = productoRow.querySelector('.precio-unitario');
        const eliminarBtn = productoRow.querySelector('.eliminar-producto');

        select.addEventListener('change', function () {
            if (this.value) {
                const precioBase = this.options[this.selectedIndex].getAttribute('data-precio');
                precio.value = precioBase;
                calcularSubtotal(this);
            }
        });

        cantidad.addEventListener('input', function () {
            calcularSubtotal(this);
        });

        precio.addEventListener('input', function () {
            calcularSubtotal(this);
        });

        eliminarBtn.addEventListener('click', function () {
            this.closest('.producto-row').remove();
            actualizarTotal();
        });

        function calcularSubtotal(element) {
            const row = element.closest('.producto-row');
            const cantidadVal = row.querySelector('.cantidad').value || 0;
            const precioVal = row.querySelector('.precio-unitario').value || 0;
            const subtotal = cantidadVal * precioVal;

            row.querySelector('.subtotal').textContent = '$' + subtotal.toFixed(2);
            actualizarTotal();
        }
    }

    function actualizarTotal() {
        let total = 0;
        document.querySelectorAll('.producto-row').forEach(row => {
            const cantidad = row.querySelector('.cantidad').value || 0;
            const precio = row.querySelector('.precio-unitario').value || 0;
            total += parseFloat(cantidad) * parseFloat(precio);
        });

        totalSpan.textContent = total.toFixed(2);
        totalHidden.value = total;
    }

    // Guardar producto nuevo
    if (guardarProductoBtn) {
        guardarProductoBtn.addEventListener('click', function () {
            const form = document.getElementById('formNuevoProductoRapido');
            const formData = new FormData(form);

            // Validar
            if (!formData.get('nombre') || !formData.get('precio')) {
                mostrarMensaje('Nombre y precio son obligatorios', 'warning');
                return;
            }

            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Guardando...';

            fetch(`${BASE_PATH}/modules/productos/guardar_rapido.php`, {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        mostrarMensaje('Producto agregado correctamente', 'success');

                        // Cerrar modal
                        const modal = bootstrap.Modal.getInstance(document.getElementById('nuevoProductoModal'));
                        modal.hide();

                        // Agregar el nuevo producto al select
                        agregarProductoAlSelect(data.producto);

                        // Limpiar formulario
                        form.reset();
                    } else {
                        throw new Error(data.message || 'Error al guardar');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    mostrarMensaje('Error: ' + error.message, 'danger');
                })
                .finally(() => {
                    this.disabled = false;
                    this.innerHTML = 'Guardar Producto';
                });
        });
    }

    function agregarProductoAlSelect(producto) {
        // Agregar a todos los selects de productos
        document.querySelectorAll('.producto-select').forEach(select => {
            const option = document.createElement('option');
            option.value = producto.id_producto;
            option.textContent = `${producto.nombre} (Stock: ${producto.stock})`;
            option.setAttribute('data-precio', producto.precio);
            select.appendChild(option);
        });

        // Seleccionar el nuevo producto en el último select
        const ultimoSelect = productosContainer.lastElementChild?.querySelector('.producto-select');
        if (ultimoSelect) {
            ultimoSelect.value = producto.id_producto;
            const precioBase = producto.precio;
            const precioInput = ultimoSelect.closest('.producto-row').querySelector('.precio-unitario');
            precioInput.value = precioBase;
            calcularSubtotal(ultimoSelect);
        }
    }

    // Agregar producto inicial
    setTimeout(() => {
        if (productosContainer.children.length === 0) {
            agregarBtn.click();
        }
    }, 100);
});