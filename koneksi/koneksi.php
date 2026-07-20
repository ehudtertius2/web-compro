<?php

$servername = "localhost";
<<<<<<< HEAD
$_username = "root";
$_password = "";
$_database = "db_cms_jwd";


$koneksi = mysqli_connect($servername, $_username, 
$_password, $_database);
if (!$koneksi) {
    die("Koneksi error");
}
=======
$_username = "root" ;
$_password = "";
$_database = "db_cms_jwd";

$koneksi = mysqli_connect($servername, $_username, $_password, $_database);

if(!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
    
}
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
