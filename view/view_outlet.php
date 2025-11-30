<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Outlet</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>
<body class="bg-gray-200 grid place-items-center">
   <main class="w-full max-w-[55rem] bg-white rounded-md px-[60px] py-[40px] shadow-xl absolute">
   <div class="">
            <h1 class="text-center text-4xl pb-6">VIEW OUTLET</h1>
                <table cellpadding="15" class="table-auto mx-auto">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Outlet</th>
                            <th>Alamat</th>
                            <th>No Telp</th>
                            <th colspan="2">Aksi</th>
                        </tr>
                    </thead>

                    <?php
                         $query = mysqli_query($koneksi, "SELECT * FROM tb_outlet");
                        while($baris = mysqli_fetch_assoc($query)){
                    ?>

                    <tr>
                        <td><?= $baris['id'];?></td>
                        <td><?= $baris['nama'];?></td>
                        <td><?= $baris['alamat'];?></td>
                        <td><?= $baris['telp'];?></td>
                        <td><a  href="dashboard.php?page=edit_outlet&id=<?= $baris['id'];?>">Edit</a></td>

                        <?php
                            $id = $baris['id'];
                            $hide_delete1 = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_outlet INNER JOIN tb_user ON tb_outlet.id=tb_user.id_outlet WHERE tb_outlet.id='$id'"));
                            $hide_delete2 = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_outlet INNER JOIN tb_paket ON tb_outlet.id=tb_paket.id_outlet WHERE tb_outlet.id='$id'"));
                            $hide_delete3 = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_outlet INNER JOIN tb_transaksi ON tb_outlet.id=tb_transaksi.id_outlet WHERE tb_outlet.id='$id'"));

                            if($hide_delete1[0] == '0' && $hide_delete2[0]== '0' && $hide_delete3[0]=='0'){

                        ?>

                        <td><a onclick="return confirm('Apakah ingin menghapus data')" href="delete/delete_outlet.php?id=<?= $baris['id'];?>">Delete</a></td>
                        <?php }else{
                        echo "<td></td>";
                        }?>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        <div class="mt-5 flex justify-center">
            <a href="dashboard.php?page=tambah_outlet" class="cursor-pointer mx-auto mt-2 text-black font-bold w-[max-content] hover:bg-gray-400 border-2 border-black px-2 rounded  py-1">Tambah Data Outlet</a>
        </div>
        </main>
</body>
</html>
