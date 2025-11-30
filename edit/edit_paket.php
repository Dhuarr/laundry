<?php
    $id = $_GET['id'];
    $query = mysqli_query($koneksi, "SELECT * FROM tb_paket WHERE id='$id'");
    $data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>
<body class=" bg-gray-200 place-items-center grid">
    <main class="max-w[50rem]">
        <form action="edit/proses_edit_paket.php" method="POST" class="flex flex-col gap-[1rem] bg-white px-7 py-5 rounded-md mt-1 shadow-xl">
            <h1 class="text-center text-4xl w-100">Edit Paket</h1>
            <input type="text" hidden id="" name="id_paket" value="<?=$data['id']?>">
            
        <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="jenis" class=" font-bold">Jenis</label>
            <select name="jenis" id="" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
                    <option value="kiloan" <?php if($data['jenis']=='kiloan'){echo 'selected';}?> > Kiloan</option>
                    <option value="selimut" <?php if($data['jenis']=='selimut'){echo 'selected';}?> >Selimut</option>
                    <option value="bed_cover" <?php if($data['jenis']=='bed_cover'){echo 'selected';}?> > Bed Cover</option>
                    <option value="kaos" <?php if($data['jenis']=='kaos'){echo 'selected';}?> > Kaos</option>
                    <option value="lain"  <?php if($data['jenis']=='lain'){echo 'selected';}?> >Lain</option>
            </select>
        </div>
        <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="nama_paket" class="font-bold">Nama Paket</label>
            <input type="text" name="nama_paket" value="<?=$data['nama_paket']?>"  class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
        </div>
        <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="harga" class="font-bold">Harga</label>
            <input type="text" name="harga" value="<?=$data['harga']?>"  class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
        </div>
        <div class="form-group w-100 flex flex-col gap-[.5rem]">
        <input type="submit" value="Simpan Data Paket" class="cursor-pointer mx-auto mt-2 font-bold text-black hover:bg-gray-400 border-2 border-black w-[min-content] px-2 rounded py-1">
        </div>
        </form>
    </main>
</body>
</html>