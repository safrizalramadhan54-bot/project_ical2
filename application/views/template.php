<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sistem Reservasi Hotel - Project Ical</title>

    <!-- CSS -->
    <link href="<?= base_url() ?>assets/css/bootstrap.css" rel="stylesheet" />
    <link href="<?= base_url() ?>assets/css/font-awesome.css" rel="stylesheet" />
    <link href="<?= base_url() ?>assets/css/custom-styles.css" rel="stylesheet" />
    <link href='https://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <link href="<?= base_url() ?>assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
    
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">

    <style>
        .alert { margin-top: 20px; margin-bottom: 0; }
        footer { margin-top: 50px; padding: 20px; background: #f8f8f8; border-top: 3px solid #3498db; }
        .navbar-brand { font-weight: bold; }
        .sidebar-collapse ul li a { color: #ecf0f1; }
        .sidebar-collapse ul li a:hover { background: #34495e; }
        .text-center strong { font-size: 14px; }
    </style>
</head>

<body>
<div id="wrapper">

    <!-- TOP NAVBAR -->
    <nav class="navbar navbar-default top-navbar" role="navigation">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="<?= site_url('dashboard') ?>">
                HOTEL RESERVASI
            </a>
        </div>

        <ul class="nav navbar-top-links navbar-right">
            <li class="dropdown">
                <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                    <i class="fa fa-user fa-fw"></i>
                    <?= $this->session->userdata('nama_lengkap') ? $this->session->userdata('nama_lengkap') : 'Admin' ?>
                    <i class="fa fa-caret-down"></i>
                </a>
                <ul class="dropdown-menu dropdown-user">
                    <li><a href="<?= site_url('auth/logout') ?>"><i class="fa fa-sign-out fa-fw"></i> Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>

    <!-- SIDEBAR -->
    <nav class="navbar-default navbar-side" role="navigation">
        <div class="sidebar-collapse">
            <ul class="nav" id="main-menu">

                <li><a href="<?= site_url('dashboard') ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>

                <!-- MASTER DATA -->
                <li class="text-center" style="background:#2c3e50;color:#fff;padding:12px;margin:15px 10px 10px;border-radius:8px;">
                    <strong>DATA MASTER</strong>
                </li>
                <li><a href="<?= site_url('paket') ?>"><i class="fa fa-tags"></i> Tipe paket</a></li>
                <li><a href="<?= site_url('tipe_kamar') ?>"><i class="fa fa-tags"></i> Tipe Kamar</a></li>
                <li><a href="<?= site_url('kamar') ?>"><i class="fa fa-bed"></i> Data Kamar</a></li>
                <li><a href="<?= site_url('tamu') ?>"><i class="fa fa-users"></i> Data Tamu</a></li>
                <li><a href="<?= site_url('metode_pembayaran') ?>"><i class="fa fa-credit-card"></i> Metode Pembayaran</a></li>
                <li><a href="<?= site_url('petugas') ?>"><i class="fa fa-user"></i> Petugas Housekeeping</a></li>
                <li><a href="<?= site_url('roomservice') ?>"><i class="fa fa-cutlery"></i> Menu Room Service</a></li>
                <li><a href="<?= site_url('kategori') ?>"><i class="fa fa-wrench"></i> Kategori Kerusakan</a></li>

                <!-- TRANSAKSI -->
                <li class="text-center" style="background:#27ae60;color:#fff;padding:12px;margin:25px 10px 10px;border-radius:8px;">
                    <strong>TRANSAKSI</strong>
                </li>
                <li><a href="<?= site_url('reservasi/tambah') ?>"><i class="fa fa-plus-circle text-success"></i> Buat Reservasi Baru</a></li>
                <li><a href="<?= site_url('reservasi') ?>"><i class="fa fa-calendar-check-o"></i> Daftar Reservasi</a></li>
                <li><a href="<?= site_url('housekeeping') ?>"><i class="fa fa-broom"></i> Housekeeping</a></li>
                <li><a href="<?= site_url('transaksi_roomservice') ?>"><i class="fa fa-cutlery"></i> Room Service</a></li>
                <li><a href="<?= site_url('transaksi_kerusakan') ?>"><i class="fa fa-wrench"></i> Kerusakan Kamar</a></li>
                <li><a href="<?= site_url('pembayaran') ?>"><i class="fa fa-money"></i> Riwayat Pembayaran</a></li>

                <!-- LAPORAN -->
                <li class="text-center" style="background:#e74c3c;color:#fff;padding:12px;margin:25px 10px 10px;border-radius:8px;">
                    <strong>LAPORAN PENDAPATAN</strong>
                </li>

                <li><a href="<?= site_url('laporan/harian') ?>"><i class="fa fa-calendar"></i> Pendapatan Harian</a></li>
                <li><a href="<?= site_url('laporan/bulanan') ?>"><i class="fa fa-calendar"></i> Pendapatan Bulanan</a></li>
                <li><a href="<?= site_url('laporan/periode') ?>"><i class="fa fa-calendar-o"></i> Pendapatan Periode</a></li>

                <!-- LOGOUT -->
                <li style="margin-top:60px;">
                    <a href="<?= site_url('auth/logout') ?>" class="btn btn-danger btn-block">
                        <i class="fa fa-sign-out"></i> Logout
                    </a>
                </li>

            </ul>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <div id="page-wrapper">
        <div id="page-inner">

            <!-- FLASHDATA FIX -->
            <?php if($this->session->flashdata('sukses')): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <i class="fa fa-check-circle"></i> <strong>Berhasil!</strong> <?= $this->session->flashdata('sukses') ?>
                </div>
            <?php endif; ?>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <i class="fa fa-times-circle"></i> <strong>Gagal!</strong> <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>

            <?= $contents; ?>

        </div>

        <footer class="text-center">
            <p><strong>© <?= date('Y') ?> Sistem Reservasi Hotel - Project Ical</strong> | Dibuat dengan <i class="fa fa-heart text-danger"></i> oleh Ical</p>
        </footer>
    </div>

</div>

<!-- JS -->
<script src="<?= base_url() ?>assets/js/jquery-1.10.2.js"></script>
<script src="<?= base_url() ?>assets/js/bootstrap.min.js"></script>
<script src="<?= base_url() ?>assets/js/jquery.metisMenu.js"></script>
<script src="<?= base_url() ?>assets/js/dataTables/jquery.dataTables.js"></script>
<script src="<?= base_url() ?>assets/js/dataTables/dataTables.bootstrap.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>

<script>
    $(document).ready(function () {
        $('#dataTables-example').dataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json" },
            "order": [[ 0, "desc" ]]
        });

        $('.image-popup').magnificPopup({
            type: 'image',
            closeOnContentClick: true,
            mainClass: 'mfp-fade',
            gallery: { enabled: true }
        });
    });
</script>

<script src="<?= base_url() ?>assets/js/custom-scripts.js"></script>

</body>
</html>
