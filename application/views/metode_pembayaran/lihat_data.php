<h2 class="page-header">Data Metode Pembayaran</h2>

<!-- Notifikasi Success -->
<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success">
    <?= $this->session->flashdata('success') ?>
</div>
<?php endif; ?>

<a href="<?= site_url('metode_pembayaran/post') ?>" class="btn btn-success">
    <i class="fa fa-plus"></i> Tambah Metode Pembayaran
</a>

<br><br>

<table class="table table-bordered table-striped" id="dataTables-example">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Metode</th>
            <th>Memerlukan Bukti?</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($record->result() as $r): ?>
        <tr>
            <td><?= $r->id_metode ?></td>
            <td><?= $r->nama_metode ?></td>
            <td>
                <?= $r->memerlukan_bukti == 1 
                    ? '<span class="label label-success">YA</span>' 
                    : '<span class="label label-default">TIDAK</span>' ?>
            </td>

            <td>
                <a href="<?= site_url('metode_pembayaran/edit/'.$r->id_metode) ?>" class="btn btn-primary btn-xs">
                    <i class="fa fa-edit"></i> Edit
                </a>

                <a href="<?= site_url('metode_pembayaran/delete/'.$r->id_metode) ?>" 
                   class="btn btn-danger btn-xs"
                   onclick="return confirm('Yakin ingin menghapus?');">
                    <i class="fa fa-trash"></i> Hapus
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
