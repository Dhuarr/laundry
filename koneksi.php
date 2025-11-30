<?php
$host = "localhost";
$username = "root";
$password = "";
$database_name = "laundry_harris";
$koneksi = mysqli_connect($host, $username, $password, $database_name);


if (!$koneksi) {
    die("Koneksi ke Database Gagal " . mysqli_connect_error());
}
