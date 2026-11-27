const URL_SESION = "src/modulos/acceso/controladores/loginController.php";

const botonCerrarSesion = document.getElementById("botonCerrarSesion");

const metaTokenCsrf = document.querySelector('meta[name="csrf-token"]');

function actualizarTokenSesion(response){
    const nuevoToken = response?.datos?.csrf_token;

    if (metaTokenSesion && nuevoToken){
        metaTokenSesion.setAttribute('content', nuevoToken);
    }
}

if (botonCerrarSesion) {
    botonCerrarSesion.addEventListener("click", function (){
        $.ajax({
            url: URL_SESION,
            type: "POST",
            datatype: "json",
            headers: {
                "X-CSRF-TOKEN": metaTokenSesion ? metaTokenSesion.getAttribute('content') : ''
            },
            data: {
                accion: "cerrarSesion"
            },
            succes: function (response) {
                actualizarTokenSesion(response);

                if(response.msg == 0){
                    window.location.href = response.datos.redirigir;
                }
            },
            error: function(xhr){
                const respuesta = xhr.responseJSON || {};

                actualizarTokenSesion(respuesta);
            }
        });
    });
}
