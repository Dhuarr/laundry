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
            <h1 class="text-center text-4xl pb-6">VIEW PAKET</h1>
            
                <table cellpadding="15" class="table-auto mx-auto">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nama Outlet</th>
                            <th>Jenis Paket</th>
                            <th>Nama Paket</th>
                            <th>Harga</th>
                            <th colspan="2">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                            $query = mysqli_query($koneksi, "SELECT tb_paket.id AS id_paket, tb_outlet.id AS id_outlet, nama, jenis, nama_paket, harga FROM tb_paket INNER JOIN tb_outlet ON tb_paket.id_outlet = tb_outlet.id ORDER BY tb_outlet.id");
                            $last_outlet_id = null;
                            $no = 1;
                            while($baris = mysqli_fetch_assoc($query)){
                                if($last_outlet_id !== null && $last_outlet_id != $baris['id_outlet']){
                                    $no = 1;
                                
                            
                        ?>
                    <thead>
                        <td colspan="7">&nbsp;</td>
                    </thead>
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nama Outlet</th>
                            <th>Jenis Paket</th>
                            <th>Nama Paket</th>
                            <th>Harga</th>
                            <th colspan="2">Aksi</th>
                        </tr>
                    </thead>
                            <?php
                                }
                            ?>
                        <tr>
                            <td><?=$no++?></td>
                            <td><?=$baris['nama']?></td>
                            <td><?=$baris['jenis']?></td>
                            <td><?=$baris['nama_paket']?></td>
                            <td><?=$baris['harga']?></td>
                            <td><a href="dashboard.php?page=edit_paket&id=<?=$baris['id_paket']?>">Edit</a>
                                <?php
                                    $id = $baris['id_paket'];
                                    $hide_delete = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_paket INNER JOIN tb_detail_transaksi ON tb_paket.id = tb_detail_transaksi.id_paket WHERE tb_paket.id = '$id'"));
                                    if($hide_delete [0]=='0'){
                                ?>
                            
                            <td><a onclick="return confirm('Apakah ingin menghapus data')" href="delete/delete_paket.php?id=<?= $baris['id_paket'];?>">Delete</a>
                        </td>   
                        <?php
                                    }else{
                                        echo "</td>";
                                    }
                        ?>
                        </tr>
                        <?php
                            $last_outlet_id = $baris['id_outlet'];   
                                }  
                        ?>
                    </tbody>
                </table>
            </div>
             <div class="mt-5 flex justify-center">
             <a href="dashboard.php?page=tambah_paket" class="cursor-pointer mx-auto mt-2 text-black font-bold w-[max-content] hover:bg-gray-400 border-2 border-black px-2 rounded  py-1">Tambah Paket</a>
        </div>
    </main>
</body>
</html>
