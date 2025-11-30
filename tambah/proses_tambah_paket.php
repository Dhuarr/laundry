<?php
include "../koneksi.php";

$id_outlet = $_POST['id_outlet'];
$jenis = $_POST['jenis'];
$nama_paket = $_POST['nama_paket'];
$harga = $_POST['harga'];

$query = "INSERT INTO tb_paket VALUES(NULL, '$id_outlet','$jenis','$nama_paket','$harga')";
$hasil = mysqli_query($koneksi, $query);

if(!$hasil){
    echo "Gagal Tambah Data Paket".mysqli_error($koneksi); 
}else{
    header('Location:../dashboard.php?page=paket');
    exit;
}
?>