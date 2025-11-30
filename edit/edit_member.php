<?php
$id_member = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_member WHERE id=$id_member");
$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Member</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>

<body class="bg-gray-200 grid place-items-center">
<main class="max-w[50rem]">
        <form action="edit/proses_edit_member.php" method="post" class="flex flex-col gap-[1rem] bg-white px-7 py-5 rounded-md mt-1 shadow-xl">
        <h1 class="text-center text-4xl w-100">EDIT MEMBER</h1>
            <input type="text" hidden id="" name="id" value="<?=$id_member?>">

            <div class="form-group w-100 flex flex-col gap-[.5rem] ">
            <label for="nama_member" class="font-bold">Nama Member</label>
            <input type="text" id="nama_outlet" name="nama_member" value="<?=$row['nama']?>" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400"> 
            </div>

            <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="alamat" class="font-bold">Alamat</label>
            <input type="text" id="alamat" name="alamat" value="<?=$row['alamat']?>" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
            </div>
            
            <div class="form-group w-100 flex flex-col gap-[.5rem]">
                <label for="jenis_kelamin" class="block font-bold text-black">Pilih Jenis Kelamin</label>
                    <select name="jenis_kelamin" require class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
                        <option value="Laki laki" <?php if($row['jenis_kelamin']=='Laki laki') {echo "selected";}?>>Laki Laki</option>
                        <option value="Perempuan" <?php if($row['jenis_kelamin']=='Perempuan') {echo "selected";}?>>Perempuan</option>
                    </select>
            </div>

            <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="telp" class="font-bold">No Telp</label>
            <input type="text" id="telp" name="telp" value="<?=$row['telp']?>" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
            </div>
            
            <input type="submit" value="Update Data Member" class="cursor-pointer mx-auto mt-2 font-bold text-black hover:bg-gray-400 border-2 border-black w-[min-content] px-2 rounded py-1">
        </form>
</main>
</body>

</html>