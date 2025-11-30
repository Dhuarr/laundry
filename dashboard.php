<?php
require_once "koneksi.php";
session_start();

if (!@$_SESSION["username"]) {
    exit(header("Location: login.php"));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">     -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body class="m-0 p-0 bg-violet-100">
    <nav id="navbar" class="flex justify-between items-center px-[3rem] py-[1rem] bg-white shadow-sm no-print">
        <div class="nav-content flex gap-4 items-center">
            <div class="nav-item relative group/navhead">

                <!-- DATA MASTER -->
                <?php
                if (@$_SESSION['role'] == 'admin') {
                ?>
                    <a class="flex align-items-center gap-2 transition-all hover:bg-violet-200 px-3 py-2 rounded-sm">Data Master <svg class="w-[.75rem] h-auto" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.
                            <path d="M201.4 342.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 274.7 86.6 137.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z" />
                        </svg></a>
                    <div class="dropdown absolute flex-col gap-2 bg-white shadow-sm py-2 left-0 hidden rounded-sm group-hover/navhead:flex">
                        <a class="px-4 py-2 hover:bg-violet-200 min-w-[7rem] transition-all" href="dashboard.php?page=outlet">Outlet</a>
                        <a class="px-4 py-2 hover:bg-violet-200 min-w-[7rem] transition-all" href="dashboard.php?page=paket">Paket</a>
                        <a class="px-4 py-2 hover:bg-violet-200 min-w-[7rem] transition-all" href="dashboard.php?page=user">User</a>
                    </div>
            </div>
            <!-- REGISTRASI PELANGGAN -->
            <div class="nav-item relative group/navhead">
                <a class="transition-all hover:bg-violet-200 px-3 py-2 rounded-sm" href="dashboard.php?page=member">Registrasi Pelanggan</a>
            </div>
            <!-- ENTRI TRANSAKSI -->
            <div class="nav-item relative group/navhead">
                <a class="transition-all hover:bg-violet-200 px-3 py-2 rounded-sm" href="dashboard.php?page=tambah_transaksi">Entri Transaksi</a>
            </div>
            <!-- LAPORAN -->
            <div class="nav-item relative group/navhead">
                <a class="transition-all hover:bg-violet-200 px-3 py-2 rounded-sm" href="dashboard.php?page=laporan">Laporan</a>
            </div>

        <?php
                } elseif (@$_SESSION['role'] == 'kasir') {
        ?>
            <div class="nav-content flex gap-4 items-center">
                <!-- ENTRI TRANSAKSI -->
                <div class="nav-item relative group/navhead">
                    <a class="transition-all hover:bg-violet-200 px-3 py-2 rounded-sm" href="dashboard.php?page=tambah_transaksi">Entri Transaksi</a>
                </div>
                <!-- LAPORAN -->
                <div class="nav-item relative group/navhead">
                    <a class="transition-all hover:bg-violet-200 px-3 py-2 rounded-sm" href="dashboard.php?page=laporan">Laporan</a>
                </div>
            </div>
        </div>

    <?php
                } else {
    ?>
        <!-- LAPORAN -->
        <div class="nav-item relative group/navhead">
            <a class="transition-all hover:bg-violet-200 px-3 py-2 rounded-sm" href="dashboard.php?page=laporan">Laporan</a>
        </div>
        </div>
    <?php
                }
    ?>
    </div>

    <div class="user">
        <div class="nav-item relative group/navhead">
            <a class="flex align-items-center gap-2 transition-all hover:bg-violet-200 px-3 py-2 rounded-sm"><?= $_SESSION["username"] ?> <svg class="w-[.75rem] h-auto" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                    <path d="M201.4 342.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 274.7 86.6 137.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z" />
                </svg></a>
            <div class="dropdown absolute flex-col gap-2 bg-white shadow-sm py-2 left-0 hidden rounded-sm group-hover/navhead:flex">
                <a class="px-4 py-2 hover:bg-violet-200 min-w-[7rem] transition-all" href="logout.php">Logout</a>
            </div>
        </div>

    </div>
    </nav>
    <main class="flex justify-center mt-4">
        <!-- Templating -->
        <?php
        switch (@$_GET['page']) {

                // OUTLET
            case 'outlet':
                include_once "view/view_outlet.php";
                break;

            case 'tambah_outlet':
                include_once "tambah/tambah_outlet.php";
                break;
            case 'edit_outlet':
                include_once "edit/edit_outlet.php";
                break;

                // MEMBER
            case 'member':
                include_once "view/view_member.php";
                break;

            case 'tambah_member':
                include_once "tambah/tambah_member.php";
                break;

            case 'edit_member':
                include_once "edit/edit_member.php";
                break;

                // PAKET
            case 'paket':
                include_once "view/view_paket.php";
                break;

            case 'tambah_paket':
                include_once "tambah/tambah_paket.php";
                break;

            case 'edit_paket':
                include_once "edit/edit_paket.php";
                break;

                // USER
            case 'user':
                include_once "view/view_user.php";
                break;

            case 'tambah_user':
                include_once "register/register.php";
                break;

            case 'edit_user':
                include_once "register/edit_user.php";
                break;

                // TRANSAKSI
            case 'tambah_transaksi':
                include_once "tambah/tambah_transaksi.php";
                break;

            case 'laporan':
                include_once "view/view_laporan.php";
                break;

            case 'detail_transaksi':
                include_once "tambah/detail_transaksi.php";
                break;
        }
        ?>
    </main>
</body>

</html>