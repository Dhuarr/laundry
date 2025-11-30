<?php
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_outlet WHERE id='$id'");
$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Outlet</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>
<body class="bg-gray-200 grid place-items-center">
<main class="max-w[50rem]">
        <form action="edit/proses_edit_outlet.php" method="post" class="flex flex-col gap-[1rem] bg-white px-7 py-5 rounded-md mt-1 shadow-xl">
        <h1 class="text-center text-4xl w-100">EDIT OUTLET</h1>
            <input type="text" hidden id="" name="id" value="<?=$row['id']?>">

            <div class="form-group w-100 flex flex-col gap-[.5rem] ">
            <label for="nama_outlet" class="font-bold">Nama Outlet</label>
            <input type="text" id="nama_outlet" name="nama_outlet" value="<?=$row['nama']?>" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400"> 
            </div>

            <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="alamat" class="font-bold">Alamat</label>
            <input type="text" id="alamat" name="alamat" value="<?=$row['alamat']?>" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
            </div>

            <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="telp" class="font-bold">No Telp</label>
            <input type="text" id="telp" name="telp" value="<?=$row['telp']?>" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
            </div>
            
            <input type="submit" value="Simpan Data Outlet" class="cursor-pointer mx-auto mt-2 font-bold text-black hover:bg-gray-400 border-2 border-black w-[min-content] px-2 rounded py-1">
        </form>
</main>
</body>

</html>