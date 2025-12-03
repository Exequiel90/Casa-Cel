// js/productos.js
document.addEventListener('DOMContentLoaded', function () {
    const BASE_PATH = window.location.origin + '/casa_cel';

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

    // Función para validar formulario
    function validarFormulario(form) {
        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return false;
        }
        return true;
    }

    // Preview de imagen al seleccionar archivo (Nuevo)
    const inputImagen = document.getElementById('imagen');
    if (inputImagen) {
        inputImagen.addEventListener('change', function (e) {
            const file = e.target.files[0];
            const previewContainer = document.getElementById('preview-container');

            if (file) {
                // Validar tipo
                if (!file.type.match('image/(jpeg|jpg|png)')) {
                    mostrarMensaje('Solo se permiten imágenes JPG, JPEG o PNG', 'danger');
                    this.value = '';
                    previewContainer.innerHTML = '';
                    return;
                }

                // Validar tamaño (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    mostrarMensaje('La imagen no debe superar los 2MB', 'danger');
                    this.value = '';
                    previewContainer.innerHTML = '';
                    return;
                }

                // Mostrar preview
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewContainer.innerHTML = `
                        <img src="${e.target.result}" class="img-thumbnail" style="max-width: 200px;">
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                previewContainer.innerHTML = '';
            }
        });
    }

    // Preview de imagen al seleccionar archivo (Editar)
    const inputImagenEdit = document.getElementById('edit_imagen');
    if (inputImagenEdit) {
        inputImagenEdit.addEventListener('change', function (e) {
            const file = e.target.files[0];
            const previewContainer = document.getElementById('edit-preview-container');

            if (file) {
                // Validar tipo
                if (!file.type.match('image/(jpeg|jpg|png)')) {
                    mostrarMensaje('Solo se permiten imágenes JPG, JPEG o PNG', 'danger');
                    this.value = '';
                    previewContainer.innerHTML = '';
                    return;
                }

                // Validar tamaño (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    mostrarMensaje('La imagen no debe superar los 2MB', 'danger');
                    this.value = '';
                    previewContainer.innerHTML = '';
                    return;
                }

                // Mostrar preview
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewContainer.innerHTML = `
                        <p class="text-success"><i class="bi bi-check-circle"></i> Nueva imagen seleccionada:</p>
                        <img src="${e.target.result}" class="img-thumbnail" style="max-width: 200px;">
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                previewContainer.innerHTML = '';
            }
        });
    }

    // Filtros
    const filtroCategoria = document.getElementById('filtroCategoria');
    const filtroProveedor = document.getElementById('filtroProveedor');
    const buscarProducto = document.getElementById('buscarProducto');

    function filtrarTabla() {
        const categoriaSeleccionada = filtroCategoria.value;
        const proveedorSeleccionado = filtroProveedor.value;
        const textoBusqueda = buscarProducto.value.toLowerCase();

        const filas = document.querySelectorAll('#tablaProductos tbody tr[data-categoria]');

        filas.forEach(fila => {
            const categoria = fila.getAttribute('data-categoria');
            const proveedor = fila.getAttribute('data-proveedor');
            const nombre = fila.getAttribute('data-nombre');

            let mostrar = true;

            // Filtrar por categoría
            if (categoriaSeleccionada && categoria !== categoriaSeleccionada) {
                mostrar = false;
            }

            // Filtrar por proveedor
            if (proveedorSeleccionado && proveedor !== proveedorSeleccionado) {
                mostrar = false;
            }

            // Filtrar por búsqueda
            if (textoBusqueda && !nombre.includes(textoBusqueda)) {
                mostrar = false;
            }

            fila.style.display = mostrar ? '' : 'none';
        });
    }

    if (filtroCategoria) {
        filtroCategoria.addEventListener('change', filtrarTabla);
    }

    if (filtroProveedor) {
        filtroProveedor.addEventListener('change', filtrarTabla);
    }

    if (buscarProducto) {
        buscarProducto.addEventListener('input', filtrarTabla);
    }

    // Botón Ver Producto
    document.querySelectorAll('.ver-producto').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.getAttribute('data-id');

            fetch(`${BASE_PATH}/modules/productos/obtener.php?id=${id}`)
                .then(response => response.json())
                .then(producto => {
                    if (producto.success === false) {
                        throw new Error(producto.message || 'Producto no encontrado');
                    }

                    // Construir el HTML del detalle
                    let html = `
                        <div class="row">
                            <div class="col-md-4 text-center">
                                ${producto.imagen_url ?
                            `<img src="${producto.imagen_url}" class="img-fluid rounded" alt="${producto.nombre}">` :
                            `<div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="bi bi-image fs-1"></i>
                                    </div>`
                        }
                            </div>
                            <div class="col-md-8">
                                <h4>${producto.nombre}</h4>
                                <hr>
                                <p><strong>Precio:</strong> $${parseFloat(producto.precio).toFixed(2)}</p>
                                <p><strong>Stock:</strong> ${producto.stock} unidades</p>
                                <p><strong>Categoría:</strong> ${producto.categoria || 'Sin categoría'}</p>
                                <p><strong>Proveedor:</strong> ${producto.proveedor || 'Sin proveedor'}</p>
                                <p><strong>Estado:</strong> 
                                    <span class="badge ${producto.activo == 1 ? 'bg-success' : 'bg-secondary'}">
                                        ${producto.activo == 1 ? 'Activo' : 'Inactivo'}
                                    </span>
                                </p>
                                ${producto.descripcion ? `
                                    <hr>
                                    <p><strong>Descripción:</strong></p>
                                    <p>${producto.descripcion}</p>
                                ` : ''}
                            </div>
                        </div>
                    `;

                    document.getElementById('detalle-producto-content').innerHTML = html;

                    const modal = new bootstrap.Modal(document.getElementById('verProductoModal'));
                    modal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    mostrarMensaje('Error al cargar el producto: ' + error.message, 'danger');
                });
        });
    });

    // Botón Editar Producto
    document.querySelectorAll('.editar-producto').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.getAttribute('data-id');

            fetch(`${BASE_PATH}/modules/productos/obtener.php?id=${id}`)
                .then(response => response.json())
                .then(producto => {
                    if (producto.success === false) {
                        throw new Error(producto.message || 'Producto no encontrado');
                    }

                    // Llenar el formulario
                    document.getElementById('edit_id').value = producto.id_producto;
                    document.getElementById('edit_nombre').value = producto.nombre;
                    document.getElementById('edit_precio').value = producto.precio;
                    document.getElementById('edit_descripcion').value = producto.descripcion || '';
                    document.getElementById('edit_stock').value = producto.stock;
                    document.getElementById('edit_categoria').value = producto.id_categoria;
                    document.getElementById('edit_proveedor').value = producto.id_proveedor;
                    document.getElementById('edit_activo').value = producto.activo;
                    document.getElementById('edit_imagen_actual').value = producto.imagen;

                    // Mostrar imagen actual
                    const imagenActualContainer = document.getElementById('imagen-actual-container');
                    if (producto.imagen_url) {
                        imagenActualContainer.innerHTML = `
                            <img src="${producto.imagen_url}" class="img-thumbnail" style="max-width: 200px;">
                        `;
                    } else {
                        imagenActualContainer.innerHTML = `
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 200px; height: 200px;">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        `;
                    }

                    // Limpiar preview y campo de nueva imagen
                    document.getElementById('edit_imagen').value = '';
                    document.getElementById('edit-preview-container').innerHTML = '';

                    // Limpiar validación previa
                    document.getElementById('formEditarProducto').classList.remove('was-validated');

                    const modal = new bootstrap.Modal(document.getElementById('editarProductoModal'));
                    modal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    mostrarMensaje('Error al cargar el producto: ' + error.message, 'danger');
                });
        });
    });

    // Botón Eliminar Producto
    document.querySelectorAll('.eliminar-producto').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const nombreProducto = this.closest('tr').querySelector('td:nth-child(3) strong').textContent;

            if (confirm(`¿Está seguro que desea eliminar el producto "${nombreProducto}"?\n\nEsta acción no se puede deshacer.`)) {
                this.disabled = true;

                fetch(`${BASE_PATH}/modules/productos/eliminar.php?id=${id}`, {
                    method: 'DELETE'
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            mostrarMensaje('Producto eliminado correctamente', 'success');
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            throw new Error(data.message || 'Error desconocido');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        mostrarMensaje('Error al eliminar el producto: ' + error.message, 'danger');
                        this.disabled = false;
                    });
            }
        });
    });

    // Formulario Nuevo Producto
    const formNuevo = document.getElementById('formNuevoProducto');
    if (formNuevo) {
        formNuevo.addEventListener('submit', function (e) {
            e.preventDefault();

            if (!validarFormulario(this)) {
                return;
            }

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            fetch(`${BASE_PATH}/modules/productos/guardar.php`, {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        mostrarMensaje('Producto guardado correctamente', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        throw new Error(data.message || 'Error al guardar');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    mostrarMensaje('Error al guardar el producto: ' + error.message, 'danger');
                    submitBtn.disabled = false;
                });
        });
    }

    // Formulario Editar Producto
    const formEditar = document.getElementById('formEditarProducto');
    if (formEditar) {
        formEditar.addEventListener('submit', function (e) {
            e.preventDefault();

            if (!validarFormulario(this)) {
                return;
            }

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            fetch(`${BASE_PATH}/modules/productos/actualizar.php`, {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        mostrarMensaje('Producto actualizado correctamente', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        throw new Error(data.message || 'Error al actualizar');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    mostrarMensaje('Error al actualizar el producto: ' + error.message, 'danger');
                    submitBtn.disabled = false;
                });
        });
    }

    // Limpiar formularios al cerrar modales
    const modalNuevo = document.getElementById('nuevoProductoModal');
    if (modalNuevo) {
        modalNuevo.addEventListener('hidden.bs.modal', function () {
            formNuevo.reset();
            formNuevo.classList.remove('was-validated');
            document.getElementById('preview-container').innerHTML = '';
        });
    }

    const modalEditar = document.getElementById('editarProductoModal');
    if (modalEditar) {
        modalEditar.addEventListener('hidden.bs.modal', function () {
            formEditar.reset();
            formEditar.classList.remove('was-validated');
            document.getElementById('edit-preview-container').innerHTML = '';
        });
    }
});