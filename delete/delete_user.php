<?php
include "../koneksi.php";
$id = $_GET['id'];

$hasil = mysqli_query($koneksi, "DELETE FROM tb_user WHERE id='$id'");

if(!$hasil){
    echo "Gagal menghapus data user".mysqli_error($koneksi);
}else{
    header('Location:../dashboard.php?page=user');
    exit;
}
?>