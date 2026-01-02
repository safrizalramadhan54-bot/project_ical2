<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>

<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="m-0">Daftar Reservasi</h5>
        <a href="<?= site_url('reservasi/tambah') ?>" class="btn btn-success">
            Tambah Reservasi
        </a>
    </div>

    <div class="card-body">

        <?= $this->session->flashdata('sukses')
            ? '<div class="alert alert-success">'.$this->session->flashdata('sukses').'</div>'
            : ''
        ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Tamu</th>
                        <th>Kamar</th>

                        <th>Paket</th>
                        <th>Jenis Paket</th>

                        <th>Check In</th>
                        <th>Check Out</th>

                        <th>Malam Awal</th>
                        <th>Malam Tambahan</th>
                        <th>Biaya Tambahan</th>

                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Bukti</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; foreach ($record as $r): ?>
                    <tr>

                        <td><?= $no++ ?></td>

                        <td>
                            <strong class="text-primary">
                                <?= $r->kode_reservasi ?>
                            </strong>
                        </td>

                        <td>
                            <?= $r->nama_lengkap ?: '-' ?><br>
                            <small><?= $r->no_telepon ?: '-' ?></small>
                        </td>

                        <td>
                            <strong><?= $r->nomor_kamar ?: '-' ?></strong><br>
                            <small><?= $r->nama_tipe ?: '-' ?></small>
                        </td>

                        <td>
                            <?= $r->nama_paket ?: '-' ?>
                        </td>

                        <td>
                            <?= $r->jenis_paket ?: '-' ?>
                        </td>

                        <td>
                            <?= date('d-m-Y', strtotime($r->tgl_checkin)) ?>
                        </td>

                        <td>
                            <?= date('d-m-Y', strtotime($r->tgl_checkout)) ?>
                        </td>

                        <td>
                            <?= (int)$r->malam_awal ?> malam
                        </td>

                        <td>
                            <?= (int)$r->tambahan_malam ?> malam
                        </td>

                        <td>
                            Rp <?= number_format($r->biaya_tambahan, 0, ',', '.') ?>
                        </td>

                        <td>
                            <strong>
                                Rp <?= number_format($r->total_harga, 0, ',', '.') ?>
                            </strong>
                        </td>

                        <td>
                            <?php if ($r->status_pembayaran == 'lunas'): ?>
                                <span class="badge badge-success">LUNAS</span>
                            <?php elseif ($r->status_pembayaran == 'pending'): ?>
                                <span class="badge badge-warning">PENDING</span>
                            <?php elseif ($r->status_pembayaran == 'batal'): ?>
                                <span class="badge badge-danger">BATAL</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">-</span>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <?php if (!empty($r->foto_bukti)): ?>
                                <a href="<?= base_url('uploads/bukti/'.$r->foto_bukti) ?>" class="image-popup">
                                    <img src="<?= base_url('uploads/bukti/'.$r->foto_bukti) ?>"
                                         width="70"
                                         class="img-thumbnail">
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>

                        <td>
                            <a href="<?= site_url('reservasi/edit/'.$r->id_reservasi) ?>"
                               class="btn btn-warning btn-sm">
                               Edit
                            </a>

                            <a href="<?= site_url('reservasi/hapus/'.$r->id_reservasi) ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus data reservasi ini?')">
                               Hapus
                            </a>
                        </td>

                    </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    $('.image-popup').magnificPopup({
        type: 'image',
        closeOnContentClick: true,
        mainClass: 'mfp-fade'
    });
});
</script>
