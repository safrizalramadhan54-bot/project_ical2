<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary">Riwayat Pembayaran Reservasi</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kode Reservasi</th>
                        <th>Tamu</th>
                        <th>Kamar</th>
                        <th>Metode</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($record as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($r->tgl_checkin)) ?></td>
                        <td><strong class="text-primary"><?= $r->kode_reservasi ?></strong></td>
                        <td>
                            <?= $r->nama_lengkap ? $r->nama_lengkap : '<i class="text-muted">Tamu Hilang</i>' ?><br>
                            <small class="text-muted"><?= $r->no_telepon ?: '-' ?></small>
                        </td>
                        <td>
                            <strong><?= $r->nomor_kamar ?: '<i class="text-danger">Kamar Dihapus</i>' ?></strong><br>
                            <small><?= $r->nama_tipe ? $r->nama_tipe : '<i class="text-danger">Tipe Dihapus</i>' ?></small>
                        </td>
                        <td><?= $r->nama_metode ? $r->nama_metode : '<i class="text-muted">Tidak ada</i>' ?></td>
                        <td><strong>Rp <?= number_format($r->jumlah_bayar ?: $r->total_harga, 0, ',', '.') ?></strong></td>
                        <td>
                            <?php 
                            $status = $r->status_bayar ?: 'pending';
                            if($status == 'lunas') echo '<span class="badge badge-success">LUNAS</span>';
                            elseif($status == 'pending') echo '<span class="badge badge-warning">PENDING</span>';
                            else echo '<span class="badge badge-danger">GAGAL</span>';
                            ?>
                        </td>
                        <td class="text-center">
                            <?php if($r->foto_bukti): ?>
                                <a href="<?= base_url('uploads/bukti/'.$r->foto_bukti) ?>" class="image-popup">
                                    <img src="<?= base_url('uploads/bukti/'.$r->foto_bukti) ?>" width="70" class="img-thumbnail shadow-sm">
                                </a>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Magnific Popup untuk zoom foto -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
<script>
$(document).ready(function() {
    $('.image-popup').magnificPopup({
        type: 'image',
        closeOnContentClick: true,
        mainClass: 'mfp-fade'
    });
});
</script>