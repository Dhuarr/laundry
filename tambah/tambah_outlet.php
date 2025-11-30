<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Outlet</title>
    <!-- Ni tailwindcss buat apa je? -->
    <!-- <link href="http
    s://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet"> -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Apalah harusnya ini kasik ../ biar turun folder dulu -->
    <!-- <link rel="stylesheet" href="styles.css"> -->
    <link rel="stylesheet" href="../styles.css">
</head>

<body class="bg-gray-200 grid place-items-center">
<main class="max-w-[50rem]">
    <form action="./tambah/proses_tambah_outlet.php" method="POST" class="flex flex-col gap-[1rem] bg-white px-7 py-5 rounded-md mt-1 shadow-xl">
        <h1 class="text-center text-4xl">TAMBAH OUTLET</h1>

        <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="nama_outlet" class="block font-bold text-black">Nama Outlet</label>
            <input type="text" name="nama_outlet" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
        </div>
        
        <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="alamat" class="block font-bold text-black">Alamat</label>
            <input type="text" name="alamat" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
        </div>

        <div class="form-group w-100 flex flex-col gap-[.5rem]">
            <label for="telp" class="block font-bold text-black">No Telp</label>
            <input type="text" name="telp" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
        </div>

        <div class="text-center ">
            <input type="submit" value="Simpan Data Outlet" class="cursor-pointer mx-auto mt-2 font-bold text-black hover:bg-gray-400 border-2 border-black w-[min-content] px-2 rounded py-1">
        </div>
    </form>
</main>
</body>
</html>
