<?php
//KONEKSI DATABASE
require_once __DIR__ . '/../config/init.php';
require_once __DIR__ . '/../config/auth.php';
include __DIR__ . '/../config/koneksi.php';



//AUTENTIKASI SESSION
if (
    !isset($_SESSION['login']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}
//MENGAMBIL DATA USER DARI DATABASE
$query = mysqli_query($koneksi, "SELECT * FROM user");




//TAMBAH USER PHP
if (isset($_POST['tambah_user'])) {

    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $role     = $_POST['role'];

    // insert ke database
    mysqli_query($koneksi, "
        INSERT INTO user (username, password, role)
        VALUES ('$username', '$password', '$role')
    ");
   
  //  SET FLASH MESSAGE
   $_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'User <strong>'.$username.'</strong> berhasil ditambahkan pada ' . date('d M Y, H:i')];

    header("Location: user.php");
    exit;
};




//EDIT USER PHP
if (isset($_POST['edit_user'])) {

    $id_user  = $_POST['id_user'];
    $username = $_POST['username'];
    $role     = $_POST['role'];

    // kalau password diisi
    if (!empty($_POST['password'])) {
        $password = md5($_POST['password']);

        mysqli_query($koneksi, "
            UPDATE user SET
                username = '$username',
                password = '$password',
                role = '$role',
                dimodifikasi = NOW()
            WHERE id_user = '$id_user'
        ");

    } else {
        // kalau password kosong → tidak diubah
        mysqli_query($koneksi, "
            UPDATE user SET
                username = '$username',
                role = '$role',
                dimodifikasi = NOW()
            WHERE id_user = '$id_user'
        ");
    }

    // FLASH MESSAGE
    $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'User <strong>'.$username.'</strong> berhasil diperbarui pada ' . date('d M Y, H:i')
    ];

    header("Location: user.php");
    exit;
}



//HAPUS USER PHP
if (isset($_POST['hapus_user'])) {

    $id_user = $_POST['id_user'] ?? null;

    if ($id_user) {

        // ambil nama alat SEBELUM delete
        $result = mysqli_query($koneksi, "
            SELECT username FROM user WHERE id_user = '$id_user'
        ");

        $row = mysqli_fetch_assoc($result);

        // fallback jika data tidak ada
        $username_deleted = $row['username'] ?? 'Nama';

        // hapus data
        mysqli_query($koneksi, "
            DELETE FROM user WHERE id_user = '$id_user'
        ");

        // flash message
        $_SESSION['flash'] = [
            'type' => 'danger',
            'message' => 'User <strong>'.$username_deleted.'</strong> berhasil dihapus pada '
                        . date('d M Y, H:i')
        ];
        header("Location: user.php");
    exit;
    };
};   
?>












<!----------------------------------------------BAGIAN AWAL HTML-------------------------------------------------->
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>aplikasi peminjaman alat</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= BASE_URL ?>/css/sb-admin-2.min.css?v=<?= time() ?>" rel="stylesheet">
    <link href="<?= BASE_URL ?>/vendor/datatables/dataTables.bootstrap4.min.css?v=<?= time() ?>" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/sb-admin-2.css?v=<?= time() ?>" rel="stylesheet">


    <!--CDN DataTables-->
    <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/2.3.6/css/dataTables.dataTables.min.css">


</head>







<!--------------------------------------------------------------BAGIAN BODY-------------------------------------------------->

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!------------------ BAGIAN AWAL SIDEBAR / NAVIGATION BAR (YGDISAMPING)--------------------------->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">


            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- SIDEBAR DASHBOARD -->
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- PENYEMBUNYI SIDEBAR -->
            <hr class="sidebar-divider">

            <!-- SIDEBAR HEAD -->
            <div class="sidebar-heading">
                Manajemen user
            </div>

            <!-- SIDEBAR - USER -->
            <li class="nav-item active">
                <a class="nav-link" href="user.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>User</span>
                </a>
            </li>

            <!-- PENYEMBUNYI SIDEBAR -->
            <hr class="sidebar-divider">


            <!-- SIDEBAR ALAT -->
            <div class="sidebar-heading">
                Manajemen alat
            </div>

            <!-- SIDEBAR - ALAT -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="alat.php" data-toggle="collapse" data-target="#collapsePages"
                    aria-expanded="true" aria-controls="collapsePages">
                    <i class="fas fa-fw fa-folder">
                    </i>
                    <span>Data Alat</span>
                </a>
                <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Select</h6>
                        <a class="collapse-item" href="alat.php">Alat</a>
                        <a class="collapse-item" href="register.php">Kategori</a>

                    </div>
            </li>

            <!-- SIDEBAR TRANSAKSI -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Transaksi</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Select</h6>
                        <a class="collapse-item" href="utilities-color.php">Peminjaman</a>
                        <a class="collapse-item" href="utilities-border.php">Pengembalian</a>
                    </div>
                </div>
            </li>



            <!-- SIDEBAR AKTIFITAS -->
            <div class="sidebar-heading">
                History
            </div>

            <!-- SIDEBAR AKTIFITAS -->
            <li class="nav-item">
                <a class="nav-link" href="tables.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Aktivitas</span>
                </a>
            </li>

            <!-- SIDEBAR DIVIDER -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>



        </ul>
        <!------------------------------------ BAGIANN AKHIR SIDEBAR ---------------------------------------------->











        <!-------------------------------- BAGIAN AWAL HEADBARRR / CONTENT WRAPPER ------------------------------------->

        <!-- PEMBUNGKUS KONTEN -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>


                    <!-- HEADBAR SEARCH -->
                    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">

                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>




                    <ul class="navbar-nav ml-auto">

                        <!-- HEADBAR DROPDOWN SEARCH (HANYA KETIKA TAMPILAN MOBILE) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>

                            <!-- DROPDOWN PESAN -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>


                        <!-- HEADER PERINGATAN -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <!-- Counter - Alerts -->
                                <span class="badge badge-danger badge-counter">3+</span>
                            </a>

                        <!-- PERINGATAN DROPDOWN -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    Alerts Center
                                </h6>
                        <!-- PERINGATAN 1 -->
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-file-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 12, 2019</div>
                                        <span class="font-weight-bold">A new monthly report is ready to download!</span>
                                    </div>
                                </a>
                        <!-- PERINGATAN 2 -->
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-donate text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 7, 2019</div>
                                        $290.29 has been deposited into your account!
                                    </div>
                                </a>
                        <!-- PERINGATAN 3 -->
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 2, 2019</div>
                                        Spending Alert: We've noticed unusually high spending for your account.
                                    </div>
                                </a>
                        <!--TUNJUKAN SEMUA PERINGATAN-->
                                <a class="dropdown-item text-center small text-gray-500">Show All Alerts</a>
                            </div>
                        </li>


                        <!-- HEADBAR PESAN -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope fa-fw"></i>
                        
                        <!-- Counter - Messages -->
                                <span class="badge badge-danger badge-counter">7</span>
                            </a>

                        <!-- PESAN DROPDOWN -->
                        <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                            aria-labelledby="messagesDropdown">
                            <h6 class="dropdown-header">
                                    Message Center
                            </h6>

                        <!-- PESAN 1 -->
                        <a class="dropdown-item d-flex align-items-center" href="#">
                            <div class="dropdown-list-image mr-3">
                            <img class="rounded-circle" src="img/undraw_profile_2.svg"
                            alt="...">
                            <div class="status-indicator"></div>
                            </div>
                            <div>
                                <div class="text-truncate">I have the photos that you ordered last month, how
                                would you like them sent to you?</div>
                                <div class="small text-gray-500">Jae Chun · 1d</div>
                            </div>
                        </a>
                        <!-- PESAN 2 -->
                        <a class="dropdown-item d-flex align-items-center" href="#">
                            <div class="dropdown-list-image mr-3">
                            <img class="rounded-circle" src="img/undraw_profile_3.svg"
                            alt="...">
                                <div class="status-indicator bg-warning"></div>
                            </div>
                            <div>
                                <div class="text-truncate">Last month's report looks great, I am very happy with
                                the progress so far, keep up the good work!</div>
                                <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                            </div>
                        </a>
                        <!-- PESAN 3 -->
                        <a class="dropdown-item d-flex align-items-center" href="#">
                            <div class="dropdown-list-image mr-3">
                                <img class="rounded-circle" src="https://source.unsplash.com/Mv9hjnEUHR4/60x60"
                                alt="...">
                                <div class="status-indicator bg-success"></div>
                            </div>
                            <div>
                                <div class="text-truncate">Am I a good boy? The reason I ask is because someone
                                 told me that people say this to all dogs, even if they aren't good...</div>
                                <div class="small text-gray-500">Chicken the Dog · 2w</div>
                            </div>
                        </a>
                        <!---TUNJUKAN SEMUA PESAN-->
                        <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
                        </div>
                        </li>
                        <div class="topbar-divider d-none d-sm-block"></div>






                        <!------------ HEADER NAVIGASI PROFILE ------------------------------>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <b style="font-size: 12px;"><?= $_SESSION['username']; ?></b><br><?= $_SESSION['role']; ?>
                                </span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                        <!-- Dropdown - INFORMASI PENGGUNA -->

                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Settings
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Activity Log
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item"
                                    href=""
                                    data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                        </div>
                    </li>

                </ul>
            </nav>
<!----------------------------------------------- BAGIAN AKHIR TOPBAR / HEADER -------------------------------------------->













<!--------------------------------------------------ISI KONTEN DISINI----------------------------------------------------------->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Data User</h1>
                    <p class="mb-4">Data Pengguna berisi data peminjam, petugas dan admin </p>

                    <!-- BUTTON TAMBAH USER -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex align-items-center gap-2">
                            <button onclick=showTambahDialog(true) class="btn btn-primary">Tambah Data&nbsp<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-add" viewBox="0 0 16 16">
                                    <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0m-2-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4" />
                                    <path d="M8.256 14a4.5 4.5 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10q.39 0 .74.025c.226-.341.496-.65.804-.918Q8.844 9.002 8 9c-5 0-6 3-6 4s1 1 1 1z" />
                                </svg>
                            </button>
                        

                     <!-- PESAN ALERT -->                       
                            <?php if (isset($_SESSION['flash'])) : ?>
                            <div class="alert alert-<?= $_SESSION['flash']['type'] ?> 
                                        alert-inline alert-dismissible mb-0 
                                        d-flex align-items-center flex-grow-1"
                                role="alert">

                                <i class="fas 
                                    <?= $_SESSION['flash']['type'] === 'success'
                                        ? 'fa-check-circle'
                                        : 'fa-exclamation-triangle' ?>
                                    me-2">
                                </i>

                                <div>
                                    <?= $_SESSION['flash']['message'] ?>
                                </div>

                                <button type="button" class="close ml-auto" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <?php unset($_SESSION['flash']); endif; ?>                    
                    <!--pnutup card header  0-->
                 </div>



                
                   

                    <!---------------------- ISI TABEL USER----------------------->
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>id</th>
                                            <th>Username</th>
                                            <th>Role</th>
                                            <th>Dimodifikasi</th>
                                            <th>Opsi</th>
                                        </tr>
                                    </thead>

                    <!--ISI DATA DARI DATABASE-->
                                    <tbody>
                                        <?php $no = 1; ?>
                                        <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                                            <tr>
                                                <td><?= $no ?></td>
                                                <td><?= $row['username'] ?></td>
                                                <td><?= $row['role'] ?></td>
                                                <td><?= $row['dimodifikasi'] ?></td>
                                                <td>

                        <!-- TOMBOL EDIT-->
                                                    <a class="btn btn-primary btn-icon-split">
                                                        <span class="icon text-white-50">
                                                            <i><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-fill" viewBox="0 0 16 16">
                                                                    <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z" />
                                                                </svg></i>
                                                        </span>
                                                        <span
                                                            class="text" onclick="openEditUser(
                                                '<?= $row['id_user'] ?>',
                                                '<?= htmlspecialchars($row['username']) ?>',
                                                '<?= $row['role'] ?>'
                                                )">
                                                            Edit
                                                        </span>
                                                    </a>

                        <!-- TOMBOL HAPUS -->
                                                    <a class="btn btn-danger btn-icon-split">
                                                        <span class="icon text-white-50">
                                                            <i class="fas fa-trash"></i>
                                                        </span>
                                                        <span class="text" onclick="openHapusUser(
                                                    <?= $row['id_user'] ?>,
                                                    '<?= htmlspecialchars($row['username']) ?>'
                                                    )"> Hapus
                                                        </span>
                                                    </a>

                                                </td>                                            
                                            </tr>
                                        <?php $no++;
                                        endwhile; 
                                        ?>
                                    </tbody>
                        <!---AKHIR BODYTABLE--->
                                    </div>
                                </table>
                                <!---AKHIR TABLE--->
                            </div>
                            <!---AKHIR TABLE RESPONSIVE--->
                        </div>
                        <!---AKHIR CARD BODY--->
                    </div>
                <!---AKHIR CONTAINER FLUID--->
                </div>
            <!---AKHIR MAIN CONTENT--->
            </div>
<!------------------------------------------ BAGIAN AKHIR KONTEN / TABEL ------------------------------------------->








<!---------------------- FOOTER ---------------------------------------->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Develop By &copy; Rzy Perdana R.G</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->

    <!------------------------- Scroll to Top Button--->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>



    <!-------------------------------------------------------- PARA MODAL DUNIAWI ------------------------------------------------- -------->

            <!-- MODAL TAMBAH USER ONCLICK -->
                        <dialog id="tambahUser">
                            <form method="post">
                                <div class="wrapper">
                                    <h2>Tambah User</h2>
                                    <div class="input-group flex-nowrap">
                                        <span class="input-group-text"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-add" viewBox="0 0 16 16">
                                                <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0m-2-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4" />
                                                <path d="M8.256 14a4.5 4.5 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10q.39 0 .74.025c.226-.341.496-.65.804-.918Q8.844 9.002 8 9c-5 0-6 3-6 4s1 1 1 1z" />
                                            </svg></span>
                                        <input type="text" name="username" placeholder="Username" style="width: 95%;" required>
                                    </div>
                                    <div class="input-group flex-nowrap">
                                        <span class="input-group-text">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M8 0a4 4 0 0 1 4 4v2.05a2.5 2.5 0 0 1 2 2.45v5a2.5 2.5 0 0 1-2.5 2.5h-7A2.5 2.5 0 0 1 2 13.5v-5a2.5 2.5 0 0 1 2-2.45V4a4 4 0 0 1 4-4M4.5 7A1.5 1.5 0 0 0 3 8.5v5A1.5 1.5 0 0 0 4.5 15h7a1.5 1.5 0 0 0 1.5-1.5v-5A1.5 1.5 0 0 0 11.5 7zM8 1a3 3 0 0 0-3 3v2h6V4a3 3 0 0 0-3-3" />
                                            </svg>
                                        </span>
                                        <input type="text" name="password" placeholder="Password" style="width: 95%;" required>
                                    </div>

                                    <select name="role" style="width: 100%;" required>
                                        <option hidden>Pilih Role</option>
                                        <option value="admin">Admin</option>
                                        <option value="petugas">Petugas</option>
                                        <option value="peminjam">Peminjam</option>
                                    </select>


                                    <div class="mt-3 d-flex gap-2">
                                        <button type="submit" name="tambah_user" class="btn btn-primary">Simpan</button>
                                        <button type="button" class="btn btn-secondary"
                                            onclick="document.getElementById('tambahUser').close()">
                                            Batal
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </dialog>

                    <!--MODAL EDIT USER ONCLICK -->
                        <dialog id="editUser">
                            <form method="post">
                                <div class="wrapper" onclick="event.stopPropagation()">
                                    <h2>Edit User</h2>

                    <!-- id user (hidden) -->
                                    <input type="hidden" name="id_user" id="edit_id">
                    <!-- nge ganti username -->
                                    <div class="input-group flex-nowrap">
                                        <span  class="input-group-text">👤</span>
                                        <input type="text" name="username" id="edit_username" style="width: 95%;" required>
                                    </div>
                               
                                    <select name="role" id="edit_role" style="width: 100%;" required>                                 
                                        <option value="admin">Admin</option>
                                        <option value="petugas">Petugas</option>
                                        <option value="peminjam">Peminjam</option>
                                    </select>

                                    <div class="mt-3 d-flex gap-2">
                                        <button type="submit" name="edit_user" class="btn btn-primary">
                                            Simpan
                                        </button>
                                        <button type="button" class="btn btn-secondary"
                                            onclick="document.getElementById('editUser').close()">
                                            Batal
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </dialog>

                    <!--MODAL HAPUS USER ONCLICK -->
                        <dialog id="hapusUser">
                            <form method="post">
                                <div onclick="event.stopPropagation()" class="wrapper text-center">
                                    <h2>Hapus User</h2>

                                    <p>
                                        Yakin ingin menghapus user
                                        <strong id="hapus_username"></strong> ?
                                    </p>

                                    <input type="hidden" name="id_user" id="hapus_id">

                                    <div class="mt-3 d-flex gap-2 justify-content-center">
                                        <button type="submit" name="hapus_user" class="btn btn-danger">
                                            Ya, Hapus
                                        </button>
                                        <button type="button" class="btn btn-secondary"
                                            onclick="document.getElementById('hapusUser').close()">
                                            Batal
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </dialog>



<!-------------------------------------------------------- AKHIR MODAL DUNIAWI ----------------------->







    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="<?= BASE_URL ?>/logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>






    <!-----------------------------------LINKED JAVASCRIPT FILES------------------------>
    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>


    <!-- Page level custom scripts -->
    <script src="<?= BASE_URL ?>/js/demo/datatables-demo.js"></script>
    <script src="<?= BASE_URL ?>/js/script.js?v=<?= time() ?>"></script>
    <script src="<?= BASE_URL ?>/js/sb-admin-2.js"></script>

</body>
</html>