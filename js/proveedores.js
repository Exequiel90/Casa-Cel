// js/proveedores.js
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

    // Cargar localidades dinámicamente
    function cargarLocalidades(provinciaId, selectLocalidad, localidadSeleccionada = null) {
        if (!provinciaId) {
            selectLocalidad.innerHTML = '<option value="">Primero seleccione una provincia</option>';
            selectLocalidad.disabled = true;
            return;
        }

        selectLocalidad.disabled = true;
        selectLocalidad.innerHTML = '<option value="">Cargando...</option>';

        fetch(`${BASE_PATH}/modules/proveedores/localidades.php?provincia=${provinciaId}`)
            .then(response => response.json())
            .then(localidades => {
                selectLocalidad.innerHTML = '<option value="">Seleccione una localidad</option>';

                localidades.forEach(localidad => {
                    const option = document.createElement('option');
                    option.value = localidad.id_localidad;
                    option.textContent = localidad.nombre;
                    if (localidadSeleccionada && localidad.id_localidad == localidadSeleccionada) {
                        option.selected = true;
                    }
                    selectLocalidad.appendChild(option);
                });

                selectLocalidad.disabled = false;
            })
            .catch(error => {
                console.error('Error:', error);
                selectLocalidad.innerHTML = '<option value="">Error al cargar localidades</option>';
                mostrarMensaje('Error al cargar las localidades', 'danger');
            });
    }

    // Event listeners para cambio de provincia (nuevo proveedor)
    const selectProvincia = document.getElementById('provincia');
    const selectLocalidad = document.getElementById('localidad');

    if (selectProvincia && selectLocalidad) {
        selectProvincia.addEventListener('change', function () {
            cargarLocalidades(this.value, selectLocalidad);
        });
    }

    // Event listeners para cambio de provincia (editar proveedor)
    const selectProvinciaEdit = document.getElementById('edit_provincia');
    const selectLocalidadEdit = document.getElementById('edit_localidad');

    if (selectProvinciaEdit && selectLocalidadEdit) {
        selectProvinciaEdit.addEventListener('change', function () {
            cargarLocalidades(this.value, selectLocalidadEdit);
        });
    }

    // Manejar clic en botones de editar
    document.querySelectorAll('.editar-proveedor').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.getAttribute('data-id');

            fetch(`${BASE_PATH}/modules/proveedores/obtener.php?id=${id}`)
                .then(response => response.json())
                .then(proveedor => {
                    if (proveedor.success === false) {
                        throw new Error(proveedor.message || 'Proveedor no encontrado');
                    }

                    // Llenar campos básicos
                    document.getElementById('edit_id').value = proveedor.id_proveedor;
                    document.getElementById('edit_nombre').value = proveedor.nombre;
                    document.getElementById('edit_contacto').value = proveedor.contacto;
                    document.getElementById('edit_situacion_fiscal').value = proveedor.situacion_fiscal;
                    document.getElementById('edit_pais').value = proveedor.pais || 'Argentina';

                    // Cargar provincia y localidad
                    if (proveedor.id_localidad) {
                        fetch(`${BASE_PATH}/modules/proveedores/localidades.php?localidad=${proveedor.id_localidad}`)
                            .then(response => response.json())
                            .then(data => {
                                selectProvinciaEdit.value = data.id_provincia;
                                cargarLocalidades(data.id_provincia, selectLocalidadEdit, proveedor.id_localidad);
                            })
                            .catch(error => {
                                console.error('Error al cargar localidad:', error);
                            });
                    }

                    // Limpiar validación previa
                    document.getElementById('formEditarProveedor').classList.remove('was-validated');

                    // Mostrar modal
                    const modal = new bootstrap.Modal(document.getElementById('editarProveedorModal'));
                    modal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    mostrarMensaje('Error al cargar los datos del proveedor: ' + error.message, 'danger');
                });
        });
    });

    // Manejar clic en botones de eliminar
    document.querySelectorAll('.eliminar-proveedor').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const nombre = this.closest('tr').querySelector('td:nth-child(2)').textContent;

            if (confirm(`¿Está seguro que desea eliminar al proveedor ${nombre}?`)) {
                this.disabled = true;

                fetch(`${BASE_PATH}/modules/proveedores/eliminar.php?id=${id}`, {
                    method: 'DELETE'
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            mostrarMensaje('Proveedor eliminado correctamente', 'success');
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            throw new Error(data.message || 'Error desconocido');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        mostrarMensaje('Error al eliminar el proveedor: ' + error.message, 'danger');
                        this.disabled = false;
                    });
            }
        });
    });

    // Formulario de nuevo proveedor
    const formNuevo = document.getElementById('formNuevoProveedor');
    if (formNuevo) {
        formNuevo.addEventListener('submit', function (e) {
            e.preventDefault();

            // Validar que se haya seleccionado una localidad
            if (selectLocalidad.disabled || !selectLocalidad.value) {
                mostrarMensaje('Por favor seleccione una provincia y localidad', 'warning');
                return;
            }

            if (!validarFormulario(this)) {
                return;
            }

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            fetch(`${BASE_PATH}/modules/proveedores/guardar.php`, {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        mostrarMensaje('Proveedor guardado correctamente', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        throw new Error(data.message || 'Error al guardar');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    mostrarMensaje('Error al guardar el proveedor: ' + error.message, 'danger');
                    submitBtn.disabled = false;
                });
        });
    }

    // Formulario de editar proveedor
    const formEditar = document.getElementById('formEditarProveedor');
    if (formEditar) {
        formEditar.addEventListener('submit', function (e) {
            e.preventDefault();

            // Validar que se haya seleccionado una localidad
            if (selectLocalidadEdit.disabled || !selectLocalidadEdit.value) {
                mostrarMensaje('Por favor seleccione una provincia y localidad', 'warning');
                return;
            }

            if (!validarFormulario(this)) {
                return;
            }

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            fetch(`${BASE_PATH}/modules/proveedores/actualizar.php`, {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        mostrarMensaje('Proveedor actualizado correctamente', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        throw new Error(data.message || 'Error al actualizar');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    mostrarMensaje('Error al actualizar el proveedor: ' + error.message, 'danger');
                    submitBtn.disabled = false;
                });
        });
    }

    // Limpiar formularios al cerrar modales
    const modalNuevo = document.getElementById('nuevoProveedorModal');
    if (modalNuevo) {
        modalNuevo.addEventListener('hidden.bs.modal', function () {
            formNuevo.reset();
            formNuevo.classList.remove('was-validated');
            selectLocalidad.innerHTML = '<option value="">Primero seleccione una provincia</option>';
            selectLocalidad.disabled = true;
        });
    }

    const modalEditar = document.getElementById('editarProveedorModal');
    if (modalEditar) {
        modalEditar.addEventListener('hidden.bs.modal', function () {
            formEditar.reset();
            formEditar.classList.remove('was-validated');
        });
    }
});