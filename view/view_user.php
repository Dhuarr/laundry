<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIEW USER</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>

<body class="bg-gray-200 grid place-items-center">
    <main class="w-full max-w-[55rem] bg-white rounded-md px-[60px] py-[40px] shadow-xl absolute">
        <div class="">
            <h1 class="text-center text-4xl pb-6">VIEW USER</h1>

            <table cellpadding="15" class="table-auto mx-auto">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama User</th>
                        <th>Username</th>
                        <th>Nama Outlet</th>
                        <th>Role</th>
                        <th colspan="2">Aksi</th>
                    </tr>
                </thead>

                <?php
                $no = 1;
                $query = mysqli_query($koneksi, "SELECT tb_user.id AS id_usr, tb_outlet.nama AS nama_outlet, tb_user.nama AS nama_user, username, role FROM tb_user INNER JOIN tb_outlet ON tb_user.id_outlet=tb_outlet.id");
                while ($baris = mysqli_fetch_assoc($query)) {
                ?>

                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $baris['nama_user']; ?></td>
                        <td><?= $baris['username']; ?></td>
                        <td><?= $baris['nama_outlet']; ?></td>
                        <td><?= $baris['role']; ?></td>
                        <td><a href="dashboard.php?page=edit_user&id=<?= $baris['id_usr']; ?>">Edit</a></td>

                        <?php
                        $id = $baris['id_usr'];
                        $hide_delete = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_user INNER JOIN tb_transaksi ON tb_user.id=tb_transaksi.id_user WHERE tb_user.id='$id'"));
                        if ($_SESSION['username'] != $baris['username'] && $hide_delete[0] == '0') {
                        ?>

                            <td><a onclick="return confirm('Apakah ingin menghapus data')" href="delete/delete_user.php?id=<?= $baris['id_usr']; ?>">Delete</a></td>

                        <?php } else {
                            echo "<td></td>";
                        } ?>

                    </tr>

                <?php } ?>
            </table>
        </div>
        <div class="mt-5 flex justify-center">
            <a href="dashboard.php?page=tambah_user" class="cursor-pointer mx-auto mt-2 text-black font-bold w-[max-content] hover:bg-gray-400 border-2 border-black px-2 rounded  py-1">Tambah Data User</a>
        </div>
    </main>
</body>

</html>