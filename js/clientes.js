// js/clientes.js
document.addEventListener('DOMContentLoaded', function () {
    // Configuración de rutas base
    const BASE_PATH = window.location.origin + '/casa_cel';

    // Función para mostrar mensajes toast
    function mostrarMensaje(mensaje, tipo = 'success') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${tipo} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
        alertDiv.style.zIndex = '9999';
        alertDiv.innerHTML = `
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        document.body.appendChild(alertDiv);

        // Auto-cerrar después de 3 segundos
        setTimeout(() => {
            alertDiv.remove();
        }, 3000);
    }

    // Validación de formularios Bootstrap
    function validarFormulario(form) {
        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return false;
        }
        return true;
    }

    // Manejar clic en botones de editar
    document.querySelectorAll('.editar-cliente').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.getAttribute('data-id');

            fetch(`${BASE_PATH}/modules/clientes/obtener_cliente.php?id=${id}`)
                .then(response => {
                    if (!response.ok) throw new Error('Error en la respuesta del servidor');
                    return response.json();
                })
                .then(cliente => {
                    if (cliente.success === false) {
                        throw new Error(cliente.message || 'Cliente no encontrado');
                    }

                    // Llenar el formulario
                    document.getElementById('edit_id').value = cliente.id_cliente;
                    document.getElementById('edit_nombre').value = cliente.nombre;
                    document.getElementById('edit_apellido').value = cliente.apellido;
                    document.getElementById('edit_dni').value = cliente.dni;
                    document.getElementById('edit_contacto').value = cliente.contacto;

                    // Limpiar validación previa
                    document.getElementById('formEditarCliente').classList.remove('was-validated');

                    // Mostrar modal
                    const modal = new bootstrap.Modal(document.getElementById('editarClienteModal'));
                    modal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    mostrarMensaje('Error al cargar los datos del cliente: ' + error.message, 'danger');
                });
        });
    });

    // Manejar clic en botones de eliminar
    document.querySelectorAll('.eliminar-cliente').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const nombreCompleto = this.closest('tr').querySelector('td:nth-child(2)').textContent + ' ' +
                this.closest('tr').querySelector('td:nth-child(3)').textContent;

            if (confirm(`¿Está seguro que desea eliminar al cliente ${nombreCompleto}?`)) {
                // Deshabilitar el botón mientras se procesa
                this.disabled = true;

                fetch(`${BASE_PATH}/modules/clientes/eliminar_cliente.php?id=${id}`, {
                    method: 'DELETE'
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            mostrarMensaje('Cliente eliminado correctamente', 'success');
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            throw new Error(data.message || 'Error desconocido');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        mostrarMensaje('Error al eliminar el cliente: ' + error.message, 'danger');
                        this.disabled = false;
                    });
            }
        });
    });

    // Validar formulario de nuevo cliente
    const formNuevo = document.getElementById('formNuevoCliente');
    formNuevo.addEventListener('submit', function (e) {
        e.preventDefault();

        if (!validarFormulario(this)) {
            return;
        }

        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;

        fetch(`${BASE_PATH}/modules/clientes/guardar_cliente.php`, {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    mostrarMensaje('Cliente guardado correctamente', 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    throw new Error(data.message || 'Error al guardar');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                mostrarMensaje('Error al guardar el cliente: ' + error.message, 'danger');
                submitBtn.disabled = false;
            });
    });

    // Validar formulario de editar cliente
    const formEditar = document.getElementById('formEditarCliente');
    formEditar.addEventListener('submit', function (e) {
        e.preventDefault();

        if (!validarFormulario(this)) {
            return;
        }

        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;

        fetch(`${BASE_PATH}/modules/clientes/actualizar_cliente.php`, {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    mostrarMensaje('Cliente actualizado correctamente', 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    throw new Error(data.message || 'Error al actualizar');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                mostrarMensaje('Error al actualizar el cliente: ' + error.message, 'danger');
                submitBtn.disabled = false;
            });
    });

    // Validación en tiempo real del DNI
    const dniInputs = document.querySelectorAll('input[name="dni"]');
    dniInputs.forEach(input => {
        input.addEventListener('input', function (e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });

    // Limpiar formularios al cerrar modales
    document.getElementById('nuevoClienteModal').addEventListener('hidden.bs.modal', function () {
        formNuevo.reset();
        formNuevo.classList.remove('was-validated');
    });

    document.getElementById('editarClienteModal').addEventListener('hidden.bs.modal', function () {
        formEditar.reset();
        formEditar.classList.remove('was-validated');
    });
});