<?php
include "../koneksi.php";
$nama = $_POST['nama_member'];
$alamat = $_POST['alamat'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tlp = $_POST['telp'];

$query = mysqli_query($koneksi, "INSERT INTO tb_member VALUES (NULL,'$nama','$alamat','$jenis_kelamin','$tlp')");

if(!$query){
    echo "Gagal Memasukan Data Member". mysqli_error($koneksi);
}else{
    echo "<script>location.href='../dashboard.php?page=member';</script>";
}