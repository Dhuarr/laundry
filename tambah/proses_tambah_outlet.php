<?php

require_once "../koneksi.php"; //seolah-olah semua code di koneksi.php bisa kita gunakan

// die('test');
// $id_outlet = $_POST['id'];
$nama_outlet = $_POST['nama_outlet'];
$alamat = $_POST['alamat'];
$telp = $_POST['telp'];

$query = mysqli_query($koneksi, "INSERT INTO tb_outlet VALUES ('','$nama_outlet', '$alamat','$telp')    ");

// var_dump($query);
if(!$query){
    echo "Gagal Memasukkan Data Obat ".mysqli_error($koneksi);
} else{
    // header('Location:view_obat.php');
    // exit;

    echo "<script>location.href='../dashboard.php?page=outlet';</script>"; //pindah ke halaman obat jika berhasil
}