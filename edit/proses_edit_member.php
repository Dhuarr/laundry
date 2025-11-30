<?php
include "../koneksi.php";
$nama = $_POST['nama_member'];
$alamat = $_POST['alamat'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$telp = $_POST['telp'];
$id_member = $_POST['id'];


$sql = "UPDATE tb_member SET nama='$nama', alamat='$alamat', jenis_kelamin='$jenis_kelamin', telp='$telp' WHERE id='$id_member'";
$query = mysqli_query($koneksi, $sql);

if(!$query){
    echo "Gagal Mengedit Data Member".mysqli_errror($koneksi);
}else{
    echo "<script>location.href='../dashboard.php?page=member';</script>";
}