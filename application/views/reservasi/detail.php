<div class="row">
    <div class="col-xs-12">
        <h2 class="page-header">
            Detail Reservasi : 
            <span class="text-primary"><?= $r->kode_reservasi ?></span>
        </h2>
        <a href="<?= site_url('reservasi') ?>" class="btn btn-secondary mb-3">
            ← Kembali
        </a>
    </div>
</div>

<div class="row">

    <!-- ================= DATA TAMU ================= -->
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header">
                <h5>Data Tamu</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">Nama Lengkap</th>
                        <td><?= $r->nama_lengkap ?></td>
                    </tr>
                    <tr>
                        <th>No Telepon</th>
                        <td><?= $r->no_telepon ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?= $r->email ?: '-' ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= DATA KAMAR ================= -->
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header">
                <h5>Data Kamar & Menginap</h5>
            </div>
            <div class="card-body">

                <table class="table table-bordered">
                    <tr>
                        <th width="40%">Nomor Kamar</th>
                        <td><?= $r->nomor_kamar ?> (<?= $r->nama_tipe ?>)</td>
                    </tr>
                    <tr>
                        <th>Harga Kamar / Malam</th>
                        <td>Rp <?= number_format($r->harga_malam, 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <th>Check In</th>
                        <td><?= date('d-m-Y', strtotime($r->tgl_checkin)) ?></td>
                    </tr>
                    <tr>
                        <th>Check Out</th>
                        <td><?= date('d-m-Y', strtotime($r->tgl_checkout)) ?></td>
                    </tr>
                    <tr>
                        <th>Malam Awal</th>
                        <td><?= $r->jumlah_malam ?> malam</td>
                    </tr>
                    <tr>
                        <th>Tambahan Malam</th>
                        <td><?= $r->tambahan_malam ?> malam</td>
                    </tr>
                    <tr>
                        <th>Biaya Tambahan</th>
                        <td>
                            Rp <?= number_format($r->biaya_tambahan, 0, ',', '.') ?>
                        </td>
                    </tr>
                </table>

                <strong>Fasilitas Kamar:</strong>
                <ul>
                    <?php 
                        $fasilitas_kamar = $r->fasilitas ? explode("\n", $r->fasilitas) : [];
                        foreach($fasilitas_kamar as $f):
                    ?>
                        <li><?= $f ?></li>
                    <?php endforeach; ?>
                </ul>

            </div>
        </div>
    </div>

</div>

<!-- ================= DATA PAKET ================= -->
<div class="row">
    <div class="col-md-12">

        <div class="card shadow mb-4">
            <div class="card-header">
                <h5>Paket Tambahan</h5>
            </div>

            <div class="card-body">

                <?php if($r->id_paket): ?>

                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Nama Paket</th>
                            <td><?= $r->nama_paket ?></td>
                        </tr>
                        <tr>
                            <th>Harga Paket</th>
                            <td>Rp <?= number_format($r->harga_paket, 0, ',', '.') ?></td>
                        </tr>
                        <tr>
                            <th>Fasilitas Paket</th>
                            <td>
                                <ul>
                                    <?php 
                                        // gunakan 'deskripsi' dari tabel paket
                                        $fasilitas_paket = $r->deskripsi ? explode("\n", $r->deskripsi) : [];
                                        foreach($fasilitas_paket as $fp):
                                    ?>
                                        <li><?= $fp ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </td>
                        </tr>
                    </table>

                <?php else: ?>

                    <div class="alert alert-info">
                        Tidak menggunakan paket tambahan.
                    </div>

                <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<!-- ================= TOTAL TAGIHAN ================= -->
<div class="row">
    <div class="col-md-12">

        <div class="card shadow mb-4 border-success">
            <div class="card-header bg-success text-white">
                <h5>Total Pembayaran</h5>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">Total Tagihan</th>
                        <td>
                            <strong class="text-success">
                                Rp <?= number_format($r->total_harga, 0, ',', '.') ?>
                            </strong>
                        </td>
                    </tr>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- ================= BUKTI PEMBAYARAN ================= -->
<?php if($r->foto_bukti): ?>
<div class="row">
    <div class="col-md-12">

        <div class="card shadow mb-4">
            <div class="card-header">
                <h5>Bukti Pembayaran</h5>
            </div>

            <div class="card-body text-center">
                <a href="<?= base_url('uploads/bukti/'.$r->foto_bukti) ?>" target="_blank">
                    <img src="<?= base_url('uploads/bukti/'.$r->foto_bukti) ?>" 
                         class="img-thumbnail"
                         width="300">
                </a>
            </div>

        </div>

    </div>
</div>
<?php endif; ?>
