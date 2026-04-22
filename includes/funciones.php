<?php


define('TEMPLATES_URL', __DIR__ . '/templates');
define('FUNCIONES_URL', __DIR__. 'funciones.php');
define('CARPETA_IMAGENES', __DIR__ . '/../imagenes/');

if (!defined('IMAGENES_URL')) {
    $imagenesUrl = '/imagenes/';
    $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
    $docReal = $docRoot !== '' && is_dir($docRoot) ? realpath($docRoot) : false;
    $projectReal = realpath(__DIR__ . '/..') ?: false;
    if ($docReal && $projectReal) {
        $docNorm = str_replace('\\', '/', $docReal);
        $projNorm = str_replace('\\', '/', $projectReal);
        if (str_starts_with(strtolower($projNorm), strtolower($docNorm))) {
            $tail = trim(substr($projNorm, strlen($docNorm)), '/');
            $imagenesUrl = ($tail === '' ? '' : '/' . $tail) . '/imagenes/';
        }
    }
    define('IMAGENES_URL', $imagenesUrl);
}

/** URL pública (ruta absoluta desde el host) de una imagen guardada en /imagenes/ */
function imagen_url(?string $nombreArchivo): string
{
    if ($nombreArchivo === null || $nombreArchivo === '') {
        return '';
    }
    return rtrim(IMAGENES_URL, '/') . '/' . ltrim($nombreArchivo, '/');
}



function incluirTemplate(string $nombre, bool $inicio = false)
{
    include TEMPLATES_URL . "/{$nombre}.php";
}

function estaAutenticado() : bool {
    session_start();
    
    $auth = $_SESSION['login'] ?? false;
    if($auth) {
        return true;
    }
 
    return false;
}

function debuguear($VARIABLE) {

    echo "<pre>";
    var_dump($VARIABLE);
    echo "</pre>";
    exit;
}

// Escapa el HTML

function s($html) : string {
    $s = htmlspecialchars($html);
    return $s;
}