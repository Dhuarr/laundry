<?php
$id_user = $_GET['id'];
$query_user = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE id=$id_user");
$row = mysqli_fetch_assoc($query_user);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>

<body class="bg-gray-200 grid place-items-center">
<main class="max-w[50rem]">
        <form action="register/proses_edit_user.php" method="post" class="flex flex-col gap-[1rem] bg-white px-7 py-5 rounded-md mt-1 shadow-xl">
        <h1 class="text-center text-4xl w-100">EDIT USER</h1>
            <input type="text" hidden id="" name="id_user" value="<?=$id_user?>">

            <div class="form-group w-100 flex flex-col gap-[.5rem] ">
            <label for="nama_user" class="font-bold">Nama user</label>
            <input type="text" id="nama_outlet" name="nama_user" value="<?=$row['nama']?>" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400"> 
            </div>

            <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="username" class="font-bold">Username</label>
            <input type="text" id="alamat" name="username" value="<?=$row['username']?>" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
            </div>

            <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="password" class="font-bold">Ganti Password</label>
            <input type="password" id="telp" name="password" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
            </div>
            
            <div class="form-group w-100 flex flex-col gap-[.5rem]">
                <label for="role" class="block font-bold text-black"></label>
                    <select name="role" require class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
                        <option value="admin" <?php if($row['role']=='admin') {echo "selected";}?>>Admin</option>
                        <option value="kasir" <?php if($row['role']=='kasir') {echo "selected";}?>>Kasir</option>
                        <option value="owner" <?php if($row['role']=='owner') {echo "selected";}?>>owner</option>

                    </select>
            </div>
            
            <input type="submit" value="Update Data User" class="cursor-pointer mx-auto mt-2 font-bold text-black hover:bg-gray-400 border-2 border-black w-[min-content] px-2 rounded py-1">
        </form>
</main>
</body>

</html>