<?php

session_start();

require_once __DIR__ . '/../../../../config/respuestasjson.php';
require_once __DIR__ . '/../../../../config/csrf.php';
require_once __DIR__ . '/../../../../config/conexion.php';
require_once __DIR__ . '/crudConsultas.php';

if (!isset($_SESSION['id_usuario'])) {
    responderJson(1, 'Sesion no valida.', null, 401);
}

$accion = $_POST['accion'] ?? '';

switch ($accion) {
    case 'listarEmpleados':
        $empleados = listarEmpleados($link);

        if ($empleados === false) {
            responderJson(1, 'No fue posible obtener los empleados.', null, 500);
        }

        responderJson(0, 'Empleados obtenidos.', ['empleados' => $empleados]);
    break;

    case 'agregarEmpleado':
        $tokenRecibido = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (!validarTokenCsrf($tokenRecibido)) {
            responderJson(1, 'Solicitud no valida.', ['csrf_token' => renovarTokenCsrf()], 403);
        }

        $nuevoToken = renovarTokenCsrf();
        $nombre = trim($_POST['nombre'] ?? '');
        $fechaDeNacimiento = trim($_POST['fechaDeNacimiento'] ?? '');
        $puesto = trim($_POST['puesto'] ?? '');

        if ($nombre === '' || $fechaDeNacimiento === '' || $puesto === '') {
            responderJson(1, 'Completa todos los campos.', ['csrf_token' => $nuevoToken], 422);
        }

        $resultado = agregarEmpleado($link, $nombre, $fechaDeNacimiento, $puesto);

        if ($resultado === false) {
            responderJson(1, 'No fue posible agregar el empleado.', ['csrf_token' => $nuevoToken], 500);
        }

        responderJson(0, 'Empleado agregado correctamente.', ['csrf_token' => $nuevoToken]);
    break;

    default:
        responderJson(1, 'Accion no valida.', null, 400);
}
?>