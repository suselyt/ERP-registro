<?php

function responderJson($msg, $respuesta, $datos = null, $codigoHttp = 200){
    http_response_code($codigoHttp);
    header('Content-Type: application/json; charset=utf-8');

    $salida = [
        'msg' => $msg,
        'respuesta' => $respuesta
    ];

    if($datos != null){
        $salida['datos'] = $datos;
    }

    echo json_encode($salida, JSON_UNESCAPED_UNICODE);

    exit;
}
?>