<?php
$host     = 'localhost';
$dbname   = 'bumper99';
$user     = 'root';
$password = '';

$link = mysqli_connect($host, $user, $password, $dbname);

if (!$link) {
    die('Error de conexión: ' . mysqli_connect_error());
}

mysqli_set_charset($link, 'utf8mb4');
