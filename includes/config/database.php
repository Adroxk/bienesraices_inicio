<?php

function conectarDb() : mysqli{
    $db = mysqli_connect('localhost', 'root', 'Aguakate135', 'bienesraices_crud');

    $db->set_charset('utf8');

    if (!$db) {
        echo "Conexión exitosa a la base de datos";
        exit;
    } 

    return $db;
}