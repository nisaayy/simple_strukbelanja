<?php

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'crud_db';

$connection = mysqli_connect($host, $user, $password, $database);

if (!$connection) {
    die ("koneksi gagal: ". mysqli_connect_error());

}
?>