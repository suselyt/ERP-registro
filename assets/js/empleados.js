const URL_EMPLEADOS = "src/modulos/empleados/registroEmpleados/crudController.php";

const metaTokenCsrf = document.querySelector('meta[name="csrf-token"]');

function actualizarTokenCsrf(response){
    const nuevoToken = response?.datos?.csrf_token;

    if (metaTokenCsrf && nuevoToken){
        metaTokenCsrf.setAttribute('content', nuevoToken);
    }
}

function mostrarMensaje(mensaje, esError) {
    const mensajeEmpleado = $('#mensajeEmpleado');
    mensajeEmpleado.text(mensaje);
    mensajeEmpleado.toggleClass('mensaje-login--error', !!esError);
}

function listarEmpleados() {
    $.ajax({
        url: URL_EMPLEADOS,
        method: "POST",
        dataType: "json",
        data: { accion: "listarEmpleados" },
        success: function(response) {
            if (response.msg !== 0) {
                $('#contenedorEmpleados').html('<p class="texto-secundario">No fue posible cargar los empleados.</p>');
                return;
            }

            const empleados = response.datos.empleados || [];
            if (empleados.length === 0) {
                $('#contenedorEmpleados').html('<p class="texto-secundario">No hay empleados registrados.</p>');
                return;
            }

            let html = '<table><thead><tr><th>ID</th><th>Nombre</th><th>Fecha de nacimiento</th><th>Puesto</th><th>Creado en</th></tr></thead><tbody>';
            empleados.forEach(function(empleado) {
                html += '<tr>';
                html += '<td>' + empleado.id_empleado + '</td>';
                html += '<td>' + empleado.nombre + '</td>';
                html += '<td>' + empleado.fecha_nacimiento + '</td>';
                html += '<td>' + empleado.puesto + '</td>';
                html += '<td>' + empleado.creado_en + '</td>';
                html += '</tr>';
            });
            html += '</tbody></table>';
            $('#contenedorEmpleados').html(html);
        },
        error: function() {
            $('#contenedorEmpleados').html('<p class="texto-secundario">No fue posible cargar los empleados.</p>');
        }
    });
}

$('#formularioEmpleado').on('submit', function(event) {
    event.preventDefault();

    $.ajax({
        url: URL_EMPLEADOS,
        method: "POST",
        dataType: "json",
        headers: {
            "X-CSRF-TOKEN": metaTokenCsrf ? metaTokenCsrf.getAttribute('content') : ''
        },
        data: {
            accion: "agregarEmpleado",
            nombre: $('#nombre').val(),
            fechaDeNacimiento: $('#fechaDeNacimiento').val(),
            puesto: $('#puesto').val()
        },
        beforeSend: function() {
            $('#botonAgregar').prop('disabled', true).text('Guardando...');
            mostrarMensaje('', false);
        },
        success: function(response) {
            actualizarTokenCsrf(response);
            if (response.msg === 0) {
                mostrarMensaje(response.respuesta, false);
                $('#formularioEmpleado')[0].reset();
                listarEmpleados();
                return;
            }
            mostrarMensaje(response.respuesta, true);
        },
        error: function(xhr) {
            const respuesta = xhr.responseJSON || {};
            actualizarTokenCsrf(respuesta);
            mostrarMensaje(respuesta.respuesta || 'No fue posible comunicarse con el controlador.', true);
        },
        complete: function() {
            $('#botonAgregar').prop('disabled', false).text('Agregar empleado');
        }
    });
});

listarEmpleados();