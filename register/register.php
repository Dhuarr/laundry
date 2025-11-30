<form action="proses_register_enkripsi.php" method="POST" id="form" class="flex flex-col gap-[1rem] w-full max-w-[35rem] mx-auto bg-white px-7 py-5 rounded-md my-4 shadow-xl">
    <h1 id="title" class="text-center text-4xl">REGISTER</h1>

    <div class="form-group w-100 flex flex-col gap-[.5rem]">
        <label for="nama_lengkap" class="block font-bold text-black">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" required class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
    </div>
    <div class="form-group w-100 flex flex-col gap-[.5rem]">
        <label for="username" class="block font-bold text-black">Username</label>
        <input type="text" name="username" required class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
    </div>
    <div class="form-group w-100 flex flex-col gap-[.5rem]">
        <label for="password" class="block font-bold text-black">Password</label>
        <input type="password" name="password" required class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
    </div>
    <label for="id_outlet" class="block font-bold text-black">Outlet</label>
    <select name="id_outlet" id="namaoutlet" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
        <?php
        include_once "../koneksi.php";
        $query = mysqli_query($koneksi, "SELECT * FROM tb_outlet");
        while ($hasil = mysqli_fetch_assoc($query)) {
        ?>
            <option value="<?= $hasil['id']; ?>"><?= $hasil['nama']; ?></option>
        <?php
        }
        ?>
    </select>

    <label for="role" class="block font-bold text-black">Level User</label>
    <select name="role" class="w-100 px-4 py-1 border-black border-2 rounded bg-gray-400">
        <option value="admin">Admin</option>
        <option value="kasir">Kasir</option>
        <option value="owner">Owner</option>
    </select>

    <div class="form-group w-100 flex flex-col gap-[.5rem]">
        <input type="submit" value="Register" class="cursor-pointer mx-auto mt-2 font-bold text-black hover:bg-gray-400 border-2 border-black w-[min-content] px-2 rounded py-1">
    </div>
</form>