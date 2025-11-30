<?php
include "../koneksi.php";
session_start();
$id_user = $_POST['id_user'];
$nama_user = $_POST['nama_user'];
$username_rgst = $_POST['username'];
$password_rgst = $_POST['password'];
$pass_hash = password_hash($pass_rgst, PASSWORD_DEFAULT);
$role = $_POST['role'];

$query = mysqli_query($koneksi, "UPDATE tb_user SET nama='$nama_user', username='$username_rgst', password='$pass_hash', role='$role' where id='$id_user'");
$_SESSION['username'] = $username_rgst;

if(!$query){
    echo "Gagal Mengedit Data User".mysqli_error($koneksi);
}else{
    echo "<script>location.href='../dashboard.php?page=user';</script>"; //pindah ke halaman obat jika berhasil
}
?>