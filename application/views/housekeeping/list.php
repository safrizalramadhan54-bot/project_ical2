<?php if($this->session->flashdata('sukses')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $this->session->flashdata('sukses') ?>
        <button type="button" class="close" data-dismiss="alert">×</button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h4>Data Housekeeping</h4>
    </div>

    <div class="card-body">
        <a href="<?= site_url('housekeeping/tambah') ?>" class="btn btn-primary mb-3">
            <i class="fa fa-plus"></i> Tambah Transaksi / Aduan
        </a>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kamar</th>
                        <th>Petugas</th>
                        <th>Shift</th>
                        <th>Keluhan</th>
                        <th>Catatan</th> <!-- 🔥 DITAMBAHKAN -->
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($record as $r): ?>
                    <tr>
                        <td><?= $r->id_hk ?></td>
                        <td><?= $r->nomor_kamar ?></td>
                        <td><?= $r->nama_petugas ?></td>
                        <td><?= ucfirst($r->shift) ?></td>
                        <td><?= $r->keluhan ?></td>

                        <td><?= $r->catatan ?></td> <!-- 🔥 DITAMBAHKAN -->

                        <td>
                            <?php if($r->status == 'sedang dibersihkan'): ?>
                                <span class="badge badge-warning">Sedang Dibersihkan</span>
                            <?php elseif($r->status == 'sudah dibersihkan'): ?>
                                <span class="badge badge-success">Sudah Dibersihkan</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Perlu Perbaikan</span>
                            <?php endif; ?>
                        </td>

                        <td><?= $r->tanggal ?></td>

                        <td>
                            <a href="<?= site_url('housekeeping/edit/'.$r->id_hk) ?>"
                               class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>

                            <a href="<?= site_url('housekeeping/hapus/'.$r->id_hk) ?>"
                               onclick="return confirm('Hapus data ini?')"
                               class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
        </div>
    </div>
</div>
