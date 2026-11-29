<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/csrf.php';

if (isset($_SESSION['id_usuario'])){
    header('Location: empleados.php');
    exit;
}

$tokenCsrf = obtenerTokenCsrf();

?>


<DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device=width, initial-scale=1.0">
        <meta name="csrf-token" content="<?= htmlspecialchars($tokenCsrf, ENT_QUOTES, 'UTF-8') ?>">
        <tittle>ERP9C Iniciar Sesión</tittle>
        <link rel="stylesheet" href="assets/css/estilos.css">

    <body class = "pagina-acceso">
        <main class="contenedor-login">
            <secction class="presentacion-login" aria-label="presentacion del sistema">
                <div class="marca-login">
                    <span class="logotipo-login">E</span>
                    <span>ERP Escolar</span>
                </div>

                <div class="contenido-presentacion">
                    <span class="etiquetas-presentacion"> sistema administracion</span>
                    <h1>La informacion de tu organizacion en un solo lugar</h1>
                    <p>
                        Consulta empleados, reportes de ventas y movimiento desde una intefaz clara, segura y adaptable.
                    </p>
                    <p class="pie-presentacion">Proyecto academico de 9C para dwebi</p>
                </div>
            </secction>

            <section class="tarjeta-login" aria-labelledby="titulologin">
                <div class="encabezado -login">
                    <span class="etiqueta-acceso">Bienvenido</span>
                    <h2 id="titulologin">iniciar sesion</h2>
                    <p class="texto-secundario"> ingresa tus datos para abrir el panel.</p>
                </div>

                <form id="formulariologin">
                    <div class="grupo-campo">
                        <label for="correo"> Correo Electronico</label>
                        <input id="correo" name="correo" type="email"
                            autocomplete="username" placeholder="nombre@empresa.local"
                            required>
                    </div>
                    <div class="grupo-campo">
                        <div class="linea-etiqueta"> </div>
                        <label for="contrasena"> contraseña</label>
                        <!-- <span>acceso seguro</span> -->
                        <input id="contrasena" name="contrasena" type="password"
                            autocomplete="current-password" placeholder="Escribe tu contraseña" required>
                    </div>

                    <button id="botonIngresar" class="boton-ingresar" type="submait">
                        <span>Ingresar al sistema</span>
                        <span aria-hidden="true">-></span>
                    </button>
                </form>
                <p id="mensaje-login" class="mensaje-login" aria-alive="polite"></p>

                <div class="datos-demostracion">
                    <strong>cuenta de desmostracion</strong>
                    <strong>admin@uttn.local | clave123</strong>
                </div>
            </section>

        </main>
        <script src="assets/lib/jquery-3.2.1.min.js"></script>
        <script src="assets/js/login.js"></script>
    </body>

    </html>