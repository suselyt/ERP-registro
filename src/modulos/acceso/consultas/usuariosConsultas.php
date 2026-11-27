<?php

function buscarUsuarioPorCorreo($link, $correo){
    $sql = "SELECT id_usuario, nombre, correo, contrasena_hash FROM usuarios WHERE correo = ? and activo = 1 LIMIT 1";

    $sentencia = mysqli_prepare($link, $sql);

    if($sentencia === false){
        return false;
    }

    mysqli_stmt_bind_param($sentencia, 's', $correo);

    mysqli_stmt_execute($sentencia);

    $resultado = mysqli_stmt_get_result($sentencia);
    $usuario = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($sentencia);

    return $usuario ?: null;
}

?>