const URL_LOGIN = "src/modulos/acceso/controladores/loginController.php";

const metaTokenCsrf = document.querySelector('meta[name="csrf-token"]');

function actualizarTokenCsrf(response){
    const nuevoToken = response?.datos?.csrf_token;

    if (metaTokenCsrf && nuevoToken){
        metaTokenCsrf.setAttribute('content', nuevoToken);
    }
}

const formulariologin = document.getElementById("formulariologin");
formulariologin.addEventListener("submit", function(event) {
    event.preventDefault();

    $.ajax({
        url: URL_LOGIN,
        method: "POST",
        datatype: "json",
        headers: {
            "X-CSRF-TOKEN": metaTokenCsrf ? metaTokenCsrf.getAttribute('content') : ''
        },
        data: {
            accion: "iniciarSesion",
            correo: document.getElementById("correo").value,
            contrasena: document.getElementById("contrasena").value
        },
        beforeSend: function() {
            $('#botonIngresar').prop('disabled', true).text('Validando...');
            $('#mensajeLogin').removeClass('mensaje-login-error').text('');
        },
        success: function(response) {
            actualizarTokenCsrf(response);

            if (response.msg === 0) {
                window.location.href = response.datos.redirigir;
                return;
            }

            $('#mensajeLogin').addClass('mensaje-login--error').text(response.respuesta);
        },
        error: function(xhr) {
            const respuesta = xhr.responseJSON || {};
            
            actualizarTokenCsrf(respuesta);

            const mensaje = respuesta.respuesta || 'No fue posible comunicarse con el controlador.';

            $('#mensajeLogin').addClass('mensaje-login--error').text(mensaje);
        },
        complete: function() {
            $('#botonIngresar').prop('disabled', false).html('<span>Ingresar al sistema</span> <span aria-hidden="true">-></span>');
        }
    });
});