<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between">
        <h5 class="m-0">Data Paket</h5>
        <a href="<?= site_url('paket/post') ?>" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Tambah Paket
        </a>
    </div>

    <div class="card-body">

        <?php if($this->session->flashdata('sukses')): ?>
            <div class="alert alert-success"><?= $this->session->flashdata('sukses') ?></div>
        <?php endif; ?>

        <table class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Paket</th>
                    <th>Jenis</th>
                    <th>Durasi</th>
                    <th>Butuh Kamar</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($record->result() as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <strong><?= $r->nama_paket ?></strong><br>
                        <small><?= $r->deskripsi ?></small>
                    </td>
                    <td><?= ucfirst(str_replace('_',' ',$r->jenis_paket)) ?></td>
                    <td><?= $r->durasi_hari ?> hari</td>
                    <td>
                        <span class="badge badge-<?= $r->butuh_kamar?'info':'secondary' ?>">
                            <?= $r->butuh_kamar?'YA':'TIDAK' ?>
                        </span>
                    </td>
                    <td>Rp <?= number_format($r->harga_paket,0,',','.') ?></td>
                    <td>
                        <span class="badge badge-<?= $r->status=='aktif'?'success':'secondary' ?>">
                            <?= strtoupper($r->status) ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= site_url('paket/edit/'.$r->id_paket) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?= site_url('paket/delete/'.$r->id_paket) ?>"
                           onclick="return confirm('Hapus paket?')"
                           class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>
