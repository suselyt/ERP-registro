<?php
session_start();
require_once __DIR__ . '/config/csrf.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit;
}

$tokenCsrf = obtenerTokenCsrf();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($tokenCsrf, ENT_QUOTES, 'UTF-8') ?>">
    <title>Empleados</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body class="pagina-acceso">
    <main class="contenedor-login">
        <section class="tarjeta-login">
            <h2>Agregar empleado</h2>
            <form id="formularioEmpleado">
                <div class="grupo-campo">
                    <label for="nombre">Nombre</label>
                    <input id="nombre" name="nombre" type="text" required>
                </div>
                <div class="grupo-campo">
                    <label for="fechaDeNacimiento">Fecha de nacimiento</label>
                    <input id="fechaDeNacimiento" name="fechaDeNacimiento" type="date" required>
                </div>
                <div class="grupo-campo">
                    <label for="puesto">Puesto</label>
                    <input id="puesto" name="puesto" type="text" required>
                </div>
                <button id="botonAgregar" class="boton-ingresar" type="submit">Agregar empleado</button>
            </form>
            <p id="mensajeEmpleado" class="mensaje-login"></p>
        </section>

        <section class="tarjeta-login">
            <h2>Empleados registrados</h2>
            <div id="contenedorEmpleados"></div>
        </section>
    </main>
    <script src="assets/lib/jquery-3.2.1.min.js"></script>
    <script src="assets/js/empleados.js"></script>
</body>
</html>