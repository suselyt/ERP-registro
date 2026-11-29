<?php

function listarEmpleados($link) {
    $sql = "SELECT id_empleado, nombre, fecha_nacimiento, puesto, creado_en FROM empleados ORDER BY id_empleado DESC";
    $resultado = mysqli_query($link, $sql);

    if ($resultado === false) {
        return false;
    }

    $empleados = [];

    while ($fila = mysqli_fetch_assoc($resultado)) {
        $empleados[] = $fila;
    }

    return $empleados;
}

function agregarEmpleado($link, $nombre, $fechaDeNacimiento, $puesto) {
    $sql = "INSERT INTO empleados (nombre, fecha_nacimiento, puesto) VALUES (?, ?, ?)";
    $sentencia = mysqli_prepare($link, $sql);

    if ($sentencia === false) {
        return false;
    }

    mysqli_stmt_bind_param($sentencia, 'sss', $nombre, $fechaDeNacimiento, $puesto);
    $resultado = mysqli_stmt_execute($sentencia);
    mysqli_stmt_close($sentencia);

    return $resultado;
}
?>