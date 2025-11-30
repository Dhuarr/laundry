<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../styles.css">
<?php
if (@$_POST['selanjutnya']) {
    $id_outlet = $_SESSION['id_outlet'];

    @$kode_invoice_terakhir = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT kode_invoice FROM tb_transaksi ORDER BY id DESC LIMIT 1"));
    if (!$kode_invoice_terakhir) {
        $kode_invoice = "INV/" . date("Y/m/d") . "/1";
    } else {
        $pecah_string = explode("/", $kode_invoice_terakhir['kode_invoice']);
        $bulan_sebelum = $pecah_string[2];
        $bulan_saat_ini = date('m');
        if ($bulan_saat_ini != $bulan_sebelum) {
            $number_urut = 1;
        } else {
            $number_urut = $pecah_string[4];
            $number_urut++;
        }
        $kode_invoice = "INV/" . date("Y/m/d") . "/" . $number_urut;
    }

    $nama_member = $_POST['nama_member'];
    $cari_id_member = mysqli_query($koneksi, "SELECT id FROM tb_member WHERE nama = '$nama_member'");
    $query_member = mysqli_fetch_assoc($cari_id_member);
    $id_member = $query_member['id'];

    date_default_timezone_set('Asia/Makassar');
    $tanggal = date("Y-m_d H:i:s");


    $batas_waktu = date("Y-m_d H:i:s", strtotime($tanggal . "+3 days"));

    $dibayar = "belum_dibayar";

    // if ($dibayar == 'dibayar') {     
    //     $tgl_bayar = $tanggal;
    // } else {
    $tgl_bayar = "0000-00-00 00:00:00";
    // }

    // if (@$_POST['biaya_tambahan']) {
    //     $biaya_tambahan = $_POST['biaya_tambahan'];
    // } else {
    $biaya_tambahan = 0;
    // }

    $cari_transaksi = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_member FROM tb_transaksi WHERE id_member='$id_member'"));
    if ($cari_transaksi % 3 == 0 && $cari_transaksi != 0) {
        $diskon = 0.1;
    } else {
        $diskon = 0;
    }

    $pajak = 0.0075;

    $status = "baru";

    $id_user = $_SESSION['id_user'];

    $hasil = mysqli_query($koneksi, "INSERT INTO tb_transaksi VALUES (NULL, '$id_outlet', '$kode_invoice', '$id_member', '$tanggal', '$batas_waktu', '$tgl_bayar', '$biaya_tambahan', '$diskon', '$pajak', '$status', '$dibayar', '$id_user')");
    $id_transaksi = mysqli_fetch_row(mysqli_query($koneksi, "SELECT LAST_INSERT_ID()"));
    $_SESSION['idtransaksi'] = $id_transaksi[0];
    if (!$hasil) {
        echo "Gagal Tambah Data Transaksi : " . mysqli_error($koneksi);
    } else {
        echo "<script>window.location.href='dashboard.php?page=detail_transaksi'</script>";

        echo $hasil;
    }
}
?>
<br>
<br>

<main class="max-w-[50rem]">
    <form action="dashboard.php?page=tambah_transaksi" method="POST" class="flex flex-col gap-[1rem] bg-white px-7 py-5 rounded-md mt-4 shadow-xl border-violet-600 border-2">

        <div class="form-group w-100 flex flex-col gap-[.5rem] items-center">
            <label for="nama_member" class="block font-bold text-black text-lg">Cari Nama Pelanggan</label>
            <input type="text" name="nama_member" class="input border-2 border-black focus:bg-violet-200" list="nama_pelanggan">

            <datalist id="nama_pelanggan">
                <?php
                $query_member = mysqli_query($koneksi, "SELECT nama FROM tb_member");
                while ($data_pelanggan = mysqli_fetch_assoc($query_member)) {
                ?>
                    <option value="<?= $data_pelanggan['nama'] ?>"></option>
                <?php
                }
                ?>
            </datalist>
        </div>


        <!-- <input type="number" name="biaya_tambahan" autocompete="off" placeholder="Biaya Tambahan">

        <select name="dibayar" id="">
            <option value="belum_dibayar">Belum Dibayar</option>
            <option value="Dibayar">Dibayar</option>
        </select> -->

        <input type="submit" name="selanjutnya" value="Selanjutnya" class="btn btn-submit">
    </form>
</main>