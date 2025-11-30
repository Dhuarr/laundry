<?php
if (@$_GET['status'] == 'baru') {
    $status = "WHERE status='baru'";
} elseif (@$_GET['status'] == 'proses') {
    $status = "WHERE status='proses'";
} elseif (@$_GET['status'] == 'selesai') {
    $status = "WHERE status='selesai'";
} elseif (@$_GET['status'] == 'diambil') {
    $status = "WHERE status='diambil'";
} else {
    $status = "";
}

if (@$_SESSION['role'] == 'admin' or @$_SESSION['role'] == 'owner') {
    $query = mysqli_query($koneksi, "SELECT *, tb_outlet.id AS id_outlet_tb_outlet, tb_outlet.nama AS nama_outlet, tb_transaksi.id AS id_transaksi, tb_member.nama AS nama_member FROM tb_detail_transaksi
    INNER JOIN tb_transaksi ON tb_detail_transaksi.id_transaksi=tb_transaksi.id
    INNER JOIN tb_member ON tb_transaksi.id_member=tb_member.id
    INNER JOIN tb_paket ON tb_detail_transaksi.id_paket=tb_paket.id
    INNER JOIN tb_outlet ON tb_transaksi.id_outlet=tb_outlet.id
    INNER JOIN tb_user ON tb_transaksi.id_user=tb_user.id $status GROUP BY kode_invoice");
} else {
    $id_outlet = $_SESSION['id_outlet'];
    if ($status == "") 
        {
        $outlet = "AND tb_outlet.id='$id_outlet'";
        } 
    else {
        $outlet = "WHERE tb_outlet.id='$id_outlet'";
    }
    $query = mysqli_query($koneksi, "SELECT *, tb_outlet.id AS id_outlet_tb_outlet, tb_outlet.nama AS nama_outlet, tb_transaksi.id AS id_transaksi, tb_member.nama AS nama_member FROM tb_detail_transaksi
    INNER JOIN tb_transaksi ON tb_detail_transaksi.id_transaksi=tb_transaksi.id
    INNER JOIN tb_member ON tb_transaksi.id_member=tb_member.id
    INNER JOIN tb_paket ON tb_detail_transaksi.id_paket=tb_paket.id
    INNER JOIN tb_outlet ON tb_transaksi.id_outlet=tb_outlet.id
    INNER JOIN tb_user ON tb_transaksi.id_user=tb_user.id $status $outlet GROUP BY kode_invoice");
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

    .bottom-only:not(:last-child) {
        border-bottom: 1px solid rgb(0 0 0 / .1);
    }
</style>
<div class="main-container main-container max-w-[70rem] w-full mx-auto my-4 flex flex-col gap-4">
    <div class="container p-4 flex flex-col gap-4 bg-white rounded-md shadow-lg border-2 border-violet-600">
        <form class="form-filter flex gap-4 w-full" action="cetak/cetak_laporan.php" target="_blank" method="POST">
            <div class="form-group">
                <label for="i-tgl-awal">Tanggal Awal</label>
                <input id="i-tgl-awal" class="input" type="date" name="masukkan_tgl_awal" required>
            </div>

            <!-- <i class="fa fa-arrow-right" style="font-size: 1.2rem; transform: scaleX(1.2); color: #6fb2a5;"></i> -->

            <div class="form-group">
                <label for="i-tgl-akhir">Tanggal Akhir</label>
                <input type="date" class="input" id="i-tgl-akhir" name="masukkan_tgl_akhir" required>
            </div>
            <button class="submit btn btn-submit ml-auto" type="submit" name="tombol_cetak_laporan">Generate Laporan</button>
        </form>

        <div class="laporan">
            <table class="laporan-table w-full">
                <!-- judul kolom -->
                <thead class="bg-violet-700 text-white font-normal">
                    <tr>
                        <td>Kode Invoice</td>
                        <td>Nama Pelanggan</td>
                        <td>Nama Paket</td>
                        <td>
                            <select class="filter-status input w-full" name="pilih_status" onchange="filterStatus(this.options[this.selectedIndex].value)">
                                <option value="">
                                    Semua status
                                </option>
                                <option value="baru" <?php if (@$_GET["status"] == 'baru') {
                                                            echo "selected";
                                                        } ?>>
                                    Baru
                                </option>
                                <option value="proses" <?php if (@$_GET["status"] == 'proses') {
                                                            echo "selected";
                                                        } ?>>
                                    Proses
                                </option>
                                <option value="selesai" <?php if (@$_GET["status"] == 'selesai') {
                                                            echo "selected";
                                                        } ?>>
                                    Selesai
                                </option>
                                <option value="diambil" <?php if (@$_GET["status"] == 'diambil') {
                                                            echo "selected";
                                                        } ?>>
                                    Diambil
                                </option>
                            </select>
                            <script>
                                function filterStatus(value) {
                                    window.location.href = 'dashboard.php?page=laporan&status=' + value;
                                }
                            </script>
                        </td>
                    </tr>
                </thead>
                <!-- judul kolom -->

                <tbody>
                    <?php
                    while ($baris = mysqli_fetch_assoc($query)) {
                        if (@$_SESSION['role'] == 'admin' or @$_SESSION['role'] == 'owner') {
                    ?>
                            <tr>
                                <td align="left">Nama Outlet : <b><?= $baris['nama_outlet'] ?></b></td>
                            </tr>
                        <?php
                        }
                        ?>



                        <tr class="bottom-only">
                            <td align="left">
                                <?php
                                $pecah_string_tanggal = explode(' ', $baris['batas_waktu']);
                                $pecah_string_hari = explode('-', $pecah_string_tanggal['0']);
                                $pecah_string_jam = explode(':', $pecah_string_tanggal['1']);

                                echo "Batas Pengambilan : " . $pecah_string_hari['2'] . "-" . $pecah_string_hari['1'] . "-" . $pecah_string_hari["0"];
                                echo "<br>";
                                echo "Jam : " . $pecah_string_jam['0'] . ":" . $pecah_string_jam["1"];
                                echo "<br><br>";

                                echo "<b>" . $baris['kode_invoice'] . "<b>";
                                ?>
                            </td>




                            <td><?= $baris['nama_member'] ?></td>




                            <td align="left"><?php
                                                $id_transaksi = $baris['id_transaksi'];
                                                $query_paket = mysqli_query($koneksi, "SELECT nama_paket, qty FROM tb_detail_transaksi INNER JOIN tb_paket ON tb_detail_transaksi.id_paket=tb_paket.id WHERE id_transaksi='$id_transaksi'");
                                                while ($data_paket = mysqli_fetch_assoc($query_paket)) {
                                                    echo $data_paket['nama_paket'];
                                                    echo "<br>";
                                                }

                                                echo "<br>";

                                                $grand_total = mysqli_fetch_row(mysqli_query($koneksi, "SELECT SUM(total_harga) FROM tb_detail_transaksi INNER JOIN tb_paket ON tb_detail_transaksi.id_paket=tb_paket.id WHERE id_transaksi='$id_transaksi'"));
                                                $pajak = $grand_total[0] * $baris['pajak'];
                                                $diskon = $grand_total[0] * $baris['diskon'];
                                                $total_keseluruhan = ($grand_total['0'] + $baris['biaya_tambahan'] + $pajak) - $diskon;
                                                echo "Total Harga : <b>Rp." . number_format($total_keseluruhan, 0, ',', '.') . "</br>";
                                                ?>
                            </td>




                            <td class="flex flex-col gap-4">
                                <select class="input" onchange="pilihStatus(this.options[this.selectedIndex].value, <?= $baris['id_transaksi'] ?>)">
                                    <option value="baru" <?php if ($baris['status'] == 'baru') {
                                                                echo "selected";
                                                            } ?>>
                                        Baru
                                    </option>
                                    <option value="proses" <?php if ($baris['status'] == 'proses') {
                                                                echo "selected";
                                                            } ?>>
                                        Proses
                                    </option>
                                    <option value="selesai" <?php if ($baris['status'] == 'selesai') {
                                                                echo "selected";
                                                            } ?>>
                                        Selesai
                                    </option>
                                    <option value="diambil" <?php if ($baris['status'] == 'diambil') {
                                                                echo "selected";
                                                            } ?>>
                                        Diambil
                                    </option>
                                </select>
                                <script>
                                    function pilihStatus(value, id) {
                                        window.location.href = 'edit/proses_edit_status_laporan.php?status=' + value +
                                            '&id=' +
                                            id;
                                    }
                                </script>

                                <?php
                                if ($baris['dibayar'] == 'belum_dibayar') {
                                    $warna = "#ffbc00"; //Kuning
                                } else {
                                    $warna = "#60dd60"; //Hijau
                                }
                                ?>
                                <a class="see-detail" style="color : <?= $warna ?>" href="dashboard.php?page=detail_transaksi&idtransaksi=<?= $baris['id_transaksi'] ?>">Lihat Detail</a>
                            </td>

                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>