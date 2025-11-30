<?php
include "../koneksi.php";
$id_paket = $_POST['id_paket'];
$jenis = $_POST['jenis'];
$nama_paket = $_POST['nama_paket'];
$harga = $_POST['harga'];

$query = "UPDATE tb_paket SET jenis='$jenis', nama_paket='$nama_paket', harga='$harga' WHERE id='$id_paket'";
$hasil = mysqli_query($koneksi, $query);

//  var_dump($query);

if(!$hasil  ){
    echo "Gagal Edit Data Paket : ".mysqli_error($koneksi);
}else{
    echo "<script>location.href='../dashboard.php?page=paket';</script>";
}