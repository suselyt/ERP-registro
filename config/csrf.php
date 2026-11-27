<?php

function crearTokenCsrf(){
    $token = bin2hex(random_bytes(32));

    $_SESSION['csrf_token'] = $token;

    return $token;
}

function obtenerTokenCsrf(){
    if(empty($_SESSION['csrf_token'])){
        return crearTokenCsrf();
    }

    return $_SESSION['csrf_token'];
}

function validarTokenCsrf($tokenRecibido){
    $tokenGuardado = $_SESSION['csrf_token'] ?? '';

    if($tokenRecibido === '' || $tokenGuardado === ''){
        return false;
    }

    return hash_equals($tokenGuardado, $tokenRecibido);
}

function renovarTokenCsrf(){
    return crearTokenCsrf();
}

?>