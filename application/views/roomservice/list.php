<!-- application/views/roomservice/list.php – VERSI AMAN 100% -->
<h3>Data Master Menu Room Service</h3>

<a href="<?= site_url('roomservice/tambah') ?>" class="btn btn-primary mb-3">
    <i class="fa fa-plus"></i> Tambah Menu Baru
</a>
<hr>

<?php if($this->session->flashdata('sukses')): ?>
    <div class="alert alert-success alert-dismissible">
        <?= $this->session->flashdata('sukses') ?>
        <button type="button" class="close" data-dismiss="alert">×</button>
    </div>
<?php endif; ?>

<table class="table table-bordered table-hover" id="dataTables-example">
    <thead class="bg-primary text-white">
        <tr>
            <th width="5%">No</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th width="15%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach($record as $r): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><strong><?= htmlspecialchars($r->nama_menu) ?></strong></td>
            <td>
                <?php if(!empty($r->kategori)): ?>
                    <span class="badge badge-info"><?= ucwords($r->kategori) ?></span>
                <?php else: ?>
                    <span class="badge badge-secondary">Belum diatur</span>
                <?php endif; ?>
            </td>
            <td class="text-right">
                <strong>Rp <?= number_format($r->harga, 0, ',', '.') ?></strong>
            </td>
            <td class="text-center">
                <a href="<?= site_url('roomservice/edit/'.$r->id_menu) ?>" 
                   class="btn btn-sm btn-warning">
                    <i class="fa fa-edit"></i>
                </a>
                <a href="<?= site_url('roomservice/hapus/'.$r->id_menu) ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Yakin hapus menu ini?')">
                    <i class="fa fa-trash"></i>
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

        <?php if(empty($record)): ?>
        <tr>
            <td colspan="5" class="text-center text-muted">
                <i>Belum ada menu room service</i>
            </td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>