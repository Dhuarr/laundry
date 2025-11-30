<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../styles.css">
<?php
if (@$_GET['idtransaksi']) {
    $idtransaksi = $_GET['idtransaksi'];
    $_SESSION['idtransaksi'] = $idtransaksi;
} elseif (@$_SESSION['idtransaksi']) {
    $idtransaksi = $_SESSION['idtransaksi'];
}

$data_transaksi = mysqli_fetch_row(mysqli_query($koneksi, "SELECT * FROM tb_transaksi INNER JOIN tb_member ON tb_transaksi. id_member=tb_member. id INNER JOIN tb_outlet ON tb_transaksi.id_outlet=tb_outlet. id INNER JOIN tb_user ON tb_transaksi.id_user=tb_user.id WHERE tb_transaksi.id='$idtransaksi'"));

if (@$_POST['pilih_paket']) {
    $qty = $_POST['qty'];
    $nama_paket = $_POST['nama_paket'];
    $row_paket = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_paket WHERE nama_paket='$nama_paket'"));
    $harga_paket = $row_paket['harga'];
    $total_harga = $qty * $harga_paket;
    $id_paket = $row_paket['id'];
    $keterangan = $_POST['keterangan'];
    mysqli_query($koneksi, "INSERT INTO tb_detail_transaksi VALUES(NULL, '$idtransaksi', '$id_paket', '$qty', '$keterangan', '$harga_paket', '$total_harga')");
    echo "<script>window.location.href=window.location.href</script>";
}

if (@$_POST['bayar_sekarang']) {
    mysqli_query($koneksi, "UPDATE tb_transaksi SET dibayar='dibayar' WHERE id='$idtransaksi'");
    echo "<script>window.location.href=window.location.href</script>";
}

if ($data_transaksi['11'] == 'belum_dibayar') {
    $pembayaran = "Belum Bayar";
    $warna = "#ffbc00";
} else {
    $pembayaran = "Lunas";
    $warna = "#60dd60";
}

if (@$_POST['tombol_biaya_tambahan']) {
    $biaya_tambahan = $_POST['biaya_tambahan'];
    mysqli_query($koneksi, "UPDATE tb_transaksi SET biaya_tambahan='$biaya_tambahan' WHERE id='$idtransaksi'");
    echo "<script>window.location.href=window.location.href</script>";
}

?>

<style>
    table,
    tr,
    td,
    th {
        border: 0;
        border-collapse: collapse;
    }

    tr,
    td,
    th {
        padding: .25rem .5rem;
    }

    .bottom-only {
        border-bottom: 1px solid rgb(0 0 0 / .1);
    }
</style>

<div class="main-container max-w-[70rem] w-full mx-auto my-4 flex flex-col gap-4">
    <div class="row flex gap-4">
        <div class="common-info min-w-[25rem] rounded-md bg-white border-2 border-violet-600 overflow-hidden shadow-lg p-4">
            <h3 class="font-bold text-violet-900 text-2xl text-center mb-[1rem]">Transaksi</h3>
            <table class="w-full border-0">
                <tbody>
                    <tr>
                        <td class="font-bold">Kode Invoice</td>
                        <td><?= $data_transaksi['2']; ?></td>
                    </tr>
                    <tr>
                        <td class="font-bold">Status</td>
                        <td><span class="badge text-sm <?= $pembayaran == "Lunas" ? "bg-green-400" : "bg-yellow-400" ?>"><?= $pembayaran; ?></span></td>
                    </tr>
                    <tr>
                        <td class="font-bold">Nama Pelanggan</td>
                        <td><?= $data_transaksi['14']; ?></td>
                    </tr>
                    <tr>
                        <td class="font-bold">No Telp</td>
                        <td><?= $data_transaksi['17']; ?></td>
                    </tr>
                    <tr>
                        <td class="font-bold">Alamat Pelanggan</td>
                        <td><?= $data_transaksi['15']; ?></td>
                    </tr>
                    <tr>
                        <td class="font-bold">Nama Kasir</td>
                        <td><?= $data_transaksi['23']; ?></td>

                    </tr>
                    <tr>
                        <td class="font-bold">Ambil Sebelum</td>
                        <td>
                            <?php
                            $data_transaksi['5'];
                            $pecah_string_tanggal = explode(" ", $data_transaksi['5']);
                            $pecah_string_hari = explode("-", $pecah_string_tanggal['0']);
                            $pecah_string_jam = explode(":", $pecah_string_tanggal['1']);

                            echo "Tanggal : " . $pecah_string_hari['2'] . "-" . $pecah_string_hari['1'] . "-" . $pecah_string_hari['0'];
                            echo "<br>";
                            echo "Jam : " . $pecah_string_jam['0'] . ":" . $pecah_string_jam['1']
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="font-bold">Status</td>
                        <td>
                            <select class="input" onchange="pilihStatus(this.options[this.selectedIndex].value, <?= $data_transaksi['0'] ?>)">
                                <option value="baru" <?php if ($data_transaksi['10'] == 'baru') {
                                                            echo "selected";
                                                        } ?>>
                                    Baru
                                </option>
                                <option value="proses" <?php if ($data_transaksi['10'] == 'proses') {
                                                            echo "selected";
                                                        } ?>>
                                    Proses
                                </option>
                                <option value="selesai" <?php if ($data_transaksi['10'] == 'selesai') {
                                                            echo "selected";
                                                        } ?>>
                                    Selesai
                                </option>
                                <option value="diambil" <?php if ($data_transaksi['10'] == 'diambil') {
                                                            echo "selected";
                                                        } ?>>
                                    Sudah Diambil
                                </option>
                            </select>
                            <script>
                                function pilihStatus(value, id) {
                                    window.location.href = 'edit/proses_edit_status.php?status=' + value + '&id=' + id;
                                }
                            </script>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- tabel atas -->

        <div class="inner-row flex gap-4 w-full flex-wrap">
            <!-- input paket-->
            <?php
            if ($data_transaksi['11'] == 'belum_dibayar') {
            ?>
                <form class="flex flex-col gap-4 min-w-[20rem] bg-white border-2 border-violet-600 rounded-md p-4 mb-auto" action="dashboard.php?page=detail_transaksi" method="POST">
                    <span>Nama Paket</span>
                    <input class="input" type="text" name="nama_paket" List="nama_paket" autocomplete="off" required>
                    <datalist id="nama_paket">
                        <?php
                        $id_outlet = $data_transaksi['18'];
                        $query_paket = mysqli_query($koneksi, "SELECT nama_paket FROM tb_paket WHERE id_outlet='$id_outlet'");
                        while ($data_paket = mysqli_fetch_assoc($query_paket)) {
                        ?>

                            <option value="<?= $data_paket['nama_paket'] ?>"></option>
                        <?php
                        }
                        ?>
                    </datalist>
                    <span>Qty</span>
                    <input class="input" type="number" name="qty" required>
                    <span>Keterangan</span>
                    <input class="input" type="text" name="keterangan" autocomplete="off">
                    <input class="btn btn-submit" type="submit" value="Masukkan Paket" name="pilih_paket">
                </form>
            <?php
            }
            ?>
            <!-- input paket -->


            <!-- biaya tambahan -->
            <?php
            if ($data_transaksi['11'] == 'belum_dibayar') {
            ?>
                <form class="flex flex-col gap-2 flex-grow bg-white border-2 border-violet-600 rounded-md p-4 mb-auto" action="dashboard.php?page=detail_transaksi" method="POST">
                    <input class="input" type="number" placeholder="Biaya Tambahan" name="biaya_tambahan">
                    <input class="btn btn-submit" type="submit" value="Tambah" name="tombol_biaya_tambahan">
                </form>
            <?php
            }
            ?>
            <!-- biaya tambahan -->
        </div>
    </div>

    <!-- tombol bayar sekarang -->
    <form class="flex items-center gap-4" action="dashboard.php?page=detail_transaksi" method="POST">
        <a onclick="window.print()" type="submit" class="btn btn-submit tidak_print" name="cetak">Cetak
            Nota</a>
        <input type="submit" <?php if ($data_transaksi['11'] == 'dibayar') echo "hidden"; ?> class="btn btn-submit btn-warning tidak_print" value="Bayar Sekarang?" name="bayar_sekarang" onclick="return confirm('apakah mau bayar sekarang?')">
    </form>

    <div class="p-4 rounded-md shadow-lg border-2 border-violet-600 bg-white">
        <!-- tabel transaksi -->
        <table class="w-full border-0">
            <thead class="bg-violet-700 text-white font-normal">
                <tr style=" font-weight:700">
                    <td>Nama Paket</td>
                    <td align="right">Keterangan</td>
                    <td align="center">Qty</td>
                    <td>Harga</td>
                    <td align="right">Total Harga</td>
                </tr>
            </thead>
            <tbody>
                <?php
                $result_detail = mysqli_query($koneksi, "SELECT * FROM tb_detail_transaksi WHERE id_transaksi='$idtransaksi'");
                while ($detail = mysqli_fetch_assoc($result_detail)) {
                ?>
                    <tr class="bottom-only">
                        <td>
                            <?php
                            $idpaket = $detail['id_paket'];
                            $paket = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama_paket, jenis, harga FROM tb_paket WHERE id='$idpaket'"));
                            echo $paket['nama_paket'];
                            echo "<br>";
                            echo $paket['jenis'];
                            ?>
                        </td>
                        <td align="right"><?= $detail['keterangan'] ?></td>
                        <td align="center"><?= $detail['qty'] ?></td>
                        <td><?= number_format($detail['harga_paket'], 0, ',', '.') ?></td>
                        <td style="font-weight:700">
                            <div class="con flex gap-4 items-center justify-end h-full">
                                <div class="num">
                                    Rp.<?= number_format($detail['total_harga'], 0, ',', '.') ?>
                                </div>

                                <?php
                                if ($data_transaksi['11'] == 'belum_dibayar') {
                                ?>
                                    <form action="delete/delete_paket_detail.php" method="GET">
                                        <input type="text" name="id" hidden value="<?= $detail['id'] ?>">
                                        <button class="no-print btn btn-submit text-xs bg-red-600 hover:bg-red-700" type="submit"><i class="fas fa-xmark"></i></button>
                                    </form>
                                <?php
                                }
                                ?>
                            </div>
                        </td>
                    </tr>
                <?php
                }
                ?>
                <?php

                $grand_total = mysqli_fetch_row(mysqli_query($koneksi, "SELECT SUM(total_harga) FROM tb_detail_transaksi INNER JOIN tb_paket ON tb_detail_transaksi.id_paket=tb_paket.id WHERE id_transaksi='$idtransaksi'"));
                if (!$grand_total['0'] == '0') {

                ?>
                    <tr>
                        <td colspan="4" style="font-weight: 700" align="right">Pajak
                        </td>
                        <td align="right" style="font-weight:700">
                            <?php
                            echo "0,75%";
                            echo "<br>";
                            $pajak = $grand_total['0'] * $data_transaksi['9'];
                            echo "Rp." . number_format($pajak, 0, ',', '.');
                            ?>
                        </td>
                    </tr>
                    <?php
                    if ($data_transaksi['7'] != '0') {
                    ?>
                        <tr>
                            <td colspan="4" style="font-weight:700" align="right">Biaya Tambahan
                            </td>
                            <td align="right" style="font-weight:700">
                                <?= "Rp." . number_format($data_transaksi['7'], 0, ',', '.'); ?>
                            </td>
                        </tr>
                    <?php
                    }
                    if ($data_transaksi['8'] != '0') {
                    ?>
                        <tr>
                            <td colspan="4" style="font-weight: 700" align="right">Diskon
                            </td>
                            <td align="right" style="font-weight:700">
                                <?php
                                echo "10%";
                                echo "<br>";
                                $diskon = $grand_total['0'] * $data_transaksi['8'];
                                echo "Rp." . number_format($diskon, 0, ',', '.');
                                ?>
                            </td>
                        </tr>
                    <?php
                    } else {
                        $diskon = 0;
                    }
                    ?>
                    <tr>
                        <td colspan="4" style="font-weight:700" align="right">Total Keseluruhan
                        </td>
                        <td align="right" style="font-weight:700">
                            <?php
                            $total_keseluruhan = ($grand_total['0'] + $data_transaksi['7'] + $pajak) - $diskon;
                            echo "Rp." . number_format($total_keseluruhan, 0, ',', '.');
                            ?>
                        </td>

                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
        <!-- tabel transaksi -->
    </div>

</div>