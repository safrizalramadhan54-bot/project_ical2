<h3>Data Kategori Kerusakan</h3>

<?php if ($this->session->flashdata('sukses')): ?>
<div class="alert alert-success"><?= $this->session->flashdata('sukses') ?></div>
<?php endif; ?>

<a href="<?= site_url('kategori/tambah') ?>" class="btn btn-primary">Tambah Kategori</a>
<hr>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php foreach($record as $r): ?>
    <tr>
        <td><?= $r->id_kategori ?></td>
        <td><?= $r->nama_kategori ?></td>
        <td>
            <a href="<?= site_url('kategori/edit/'.$r->id_kategori) ?>" class="btn btn-success btn-sm">Edit</a>
            <a href="<?= site_url('kategori/hapus/'.$r->id_kategori) ?>" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('Hapus kategori ini?');">
               Hapus
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
