<?php

function debug($variable) : string {
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}

// Escapa / Sanitizar el HTML
function s($html) : string {
    $s = htmlspecialchars($html ?? '');
    return $s;
}

function esUltimo(string $actual, string $proximo) : bool{
    if($actual !== $proximo) {
        return true;
    }
    return false;
}

// Redirecciona y corta la ejecución: sin el exit, la página protegida se enviaría igual
function redirigir(string $url) : never {
    header("Location: $url");
    exit;
}

// Inicia la sesión con una cookie que JavaScript no puede leer
// y que el navegador no envía en formularios de otros sitios
function iniciarSesion() : void {
    if(session_status() === PHP_SESSION_NONE) {
        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'cookie_secure' => !empty($_SERVER['HTTPS']),
            'use_strict_mode' => true
        ]);
    }
}

// Funcion que revisa que el usuario está autenticado
function isAuth() : void {
    iniciarSesion();

    if(!isset($_SESSION['login'])) {
        redirigir('/');
    }
}

function isAdmin() : void {
    iniciarSesion();

    if(!isset($_SESSION['admin'])) {
        redirigir('/');
    }
}
