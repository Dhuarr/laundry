<?php
include "../koneksi.php";

// $id_karyawan = $_POST['id_karyawan'];
$usernamalengkap = $_POST['nama_lengkap'];
$id_outlet_regis = $_POST['id_outlet'];
$username_rgst = $_POST['username'];
$password_rgst = $_POST['password'];
$pass_hash = password_hash($password_rgst, PASSWORD_DEFAULT); //enkripsi password
$level = $_POST['role'];

$query_username = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE username='$username_rgst'");
$cek_username = mysqli_fetch_row($query_username);

if($cek_username['0'] != 0){
    echo "<script>alert('Username sudah ada, silahkan menggunakan username yang lain');window.location.href='register.php'</script>";
}else{
    $hasil = mysqli_query($koneksi, "INSERT INTO tb_user VALUES('', '$usernamalengkap', '$username_rgst', '$pass_hash', '$id_outlet_regis', '$level')");

    
    if(!$hasil){
        echo "Gagal Register : ". mysqli_error($koneksi);
    }else{
        header('Location:../login.php');  
        exit;
    } 
}

?>