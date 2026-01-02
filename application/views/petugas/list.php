<h3>Data Petugas Housekeeping</h3>

<?php if ($this->session->flashdata('sukses')): ?>
<div class="alert alert-success"><?= $this->session->flashdata('sukses') ?></div>
<?php endif; ?>

<a href="<?= site_url('petugas/tambah') ?>" class="btn btn-primary">Tambah Petugas</a>
<hr>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Shift</th>
        <th>Aksi</th>
    </tr>

    <?php foreach($record as $r): ?>
    <tr>
        <td><?= $r->id_petugas ?></td>
        <td><?= $r->nama ?></td>
        <td><?= ucfirst($r->shift) ?></td>
        <td>
            <a href="<?= site_url('petugas/edit/'.$r->id_petugas) ?>" class="btn btn-success btn-sm">
                Edit
            </a>

            <a href="<?= site_url('petugas/hapus/'.$r->id_petugas) ?>" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin ingin menghapus petugas ini?');">
               Hapus
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
