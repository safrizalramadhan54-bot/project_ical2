<div class="row">
    <div class="col-md-12">
        <h2 class="page-header">
            Dashboard <small>Sistem Reservasi Hotel - Project Ical</small>
        </h2>
    </div>
</div>

<!-- 4 KOTAK WARNA-WARNI (SUDAH DI-FIX: created_at → tgl_reservasi) -->
<div class="row">
    <div class="col-md-3 col-sm-12 col-xs-12">
        <div class="panel panel-primary text-center no-boder bg-color-green">
            <div class="panel-body">
                <i class="fa fa-bed fa-5x"></i>
                <h3><?= $this->db->get('tipe_kamar')->num_rows(); ?></h3>
            </div>
            <div class="panel-footer back-footer-green">Tipe Kamar Tersedia</div>
        </div>
    </div>

    <div class="col-md-3 col-sm-12 col-xs-12">
        <div class="panel panel-primary text-center no-boder bg-color-blue">
            <div class="panel-body">
                <i class="fa fa-home fa-5x"></i>
                <h3><?= $this->db->get('kamar')->num_rows(); ?></h3>
            </div>
            <div class="panel-footer back-footer-blue">Total Kamar</div>
        </div>
    </div>

    <div class="col-md-3 col-sm-12 col-xs-12">
        <div class="panel panel-primary text-center no-boder bg-color-red">
            <div class="panel-body">
                <i class="fa fa-users fa-5x"></i>
                <h3><?= $this->db->get('tamu')->num_rows(); ?></h3>
            </div>
            <div class="panel-footer back-footer-red">Tamu Terdaftar</div>
        </div>
    </div>

    <div class="col-md-3 col-sm-12 col-xs-12">
        <div class="panel panel-primary text-center no-boder bg-color-brown">
            <div class="panel-body">
                <i class="fa fa-calendar-check-o fa-5x"></i>
                <h3>
                    <?php 
                    $this->db->where('DATE(tgl_reservasi)', date('Y-m-d'));
                    echo $this->db->get('reservasi')->num_rows(); 
                    ?>
                </h3>
            </div>
            <div class="panel-footer back-footer-brown">Reservasi Hari Ini</div>
        </div>
    </div>
</div>

<!-- CHART + AKTIVITAS -->
<div class="row">
    <div class="col-md-9 col-sm-12 col-xs-12">
        <div class="panel panel-default">
            <div class="panel-heading">Grafik Reservasi 7 Hari Terakhir</div>
            <div class="panel-body">
                <div id="morris-bar-chart"></div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-12 col-xs-12">
        <div class="panel panel-default">
            <div class="panel-heading">Aktivitas Hari Ini</div>
            <div class="panel-body">
                <div class="list-group">
                    <a href="<?=site_url('reservasi')?>" class="list-group-item">
                        <span class="badge badge-success">
                            <?php 
                            $this->db->where('DATE(tgl_checkin)', date('Y-m-d'));
                            echo $this->db->get('reservasi')->num_rows(); 
                            ?>
                        </span>
                        <i class="fa fa-sign-in"></i> Check-in Hari Ini
                    </a>
                    <a href="<?=site_url('reservasi')?>" class="list-group-item">
                        <span class="badge badge-danger">
                            <?php 
                            $this->db->where('DATE(tgl_checkout)', date('Y-m-d'));
                            echo $this->db->get('reservasi')->num_rows(); 
                            ?>
                        </span>
                        <i class="fa fa-sign-out"></i> Check-out Hari Ini
                    </a>
                    <a href="<?=site_url('reservasi')?>" class="list-group-item">
                        <span class="badge badge-warning">
                            <?php 
                            $this->db->select('reservasi.*');
                            $this->db->from('reservasi');
                            $this->db->join('pembayaran', 'reservasi.id_reservasi = pembayaran.id_reservasi', 'left');
                            $this->db->where('pembayaran.status', 'pending');
                            echo $this->db->get()->num_rows(); 
                            ?>
                        </span>
                        <i class="fa fa-clock-o"></i> Menunggu Pembayaran
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT CHART (SUDAH DI-FIX: created_at → tgl_reservasi) -->
<script src="<?=base_url()?>assets/js/morris/raphael-2.1.0.min.js"></script>
<script src="<?=base_url()?>assets/js/morris/morris.js"></script>
<script>
Morris.Bar({
    element: 'morris-bar-chart',
    data: [
        <?php for($i=6;$i>=0;$i--): 
            $tgl = date('Y-m-d', strtotime("-$i days"));
            $this->db->where('DATE(tgl_reservasi)', $tgl);
            $jml = $this->db->get('reservasi')->num_rows();
        ?>
        { y: '<?=date('d/m', strtotime($tgl))?>', a: <?=$jml?> },
        <?php endfor; ?>
    ],
    xkey: 'y',
    ykeys: ['a'],
    labels: ['Reservasi'],
    barColors: ['#26B99A'],
    hideHover: 'auto',
    resize: true
});
</script>