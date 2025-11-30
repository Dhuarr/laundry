<?php 
require_once "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Paket</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">     -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>
<body class="bg-gray-200 grid place-items-center">
<main class="max-w-[50rem]">

<?php 
if(@$_POST['selanjutnya']){
?>   
    <form action="./tambah/proses_tambah_paket.php" method="POST" class="flex flex-col gap-[1rem] bg-white px-7 py-5 rounded-md mt-1 shadow-xl">
    <h1 class="text-center text-4xl w-100">TAMBAH PAKET</h1>
        <input type="text" hidden name="id_outlet" value="<?=$_POST['id_outlet'];?>">

        <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="jenis" class="font-bold block text-black">Jenis Paket</label>
        <select name="jenis" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
            <option value="kiloan">Kiloan</option>
            <option value="selimut">Selimut</option>
            <option value="bed cover">Bed Cover</option>
            <option value="kaos">Kaos</option>
            <option value="lain">Lain</option>
        </select>
        </div>

        <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="nama_paket" class="block font-bold text-black">Nama Paket</label>
            <input type="text" name="nama_paket" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
        </div>

        <div  class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="harga" class="block font-bold text-black">Harga</label>
            <input type="text" name="harga" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
        </div>

        <div class="mx-auto">
        <input type="submit" value="Tambah Paket" class="cursor-ponter mx-auto font-bold text-black hover:bg-gray-400 border-2 border-black w-[min-content] px-2 rounded py-1">
    </div>
    </form>
<?php }
else { ?>
        <form action="" method="POST" class="flex flex-col gap-[1rem] bg-white px-7 py-5 rounded-md mt-1 shadow-xl">
            <h1 class="text-center text-4xl">PILIH OUTLET</h1>
            <select name="id_outlet" id="" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
                <?php
                    $query = mysqli_query($koneksi, "SELECT id, nama FROM tb_outlet");
                    while($baris = mysqli_fetch_assoc($query)){
                ?>
                <option value="<?=$baris['id']?>"><?=$baris['nama']?></option>
                <?php
                }
            ?>
            </select>
            <input type="submit" name="selanjutnya" value="Selanjutnya"  class="cursor-pointer mx-auto mt-2 font-bold text-black hover:bg-gray-400 border-2 border-black w-[min-content] px-2 rounded py-1">
        </form>
        <?php }?>
        </main>
    </body>
</html>