<div class="row">
    <div class="col-md-12">
        <h2 class="page-header">Master Tipe Kamar</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <?= anchor('tipe_kamar/post',' Tambah Tipe Kamar', 'class="btn btn-success btn-sm"') ?>
            </div>
            <div class="panel-body">
                <table class="table table-striped table-bordered" id="dataTables-example">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Tipe</th>
                            <th>Harga / Malam</th>
                            <th>Maks Dewasa</th>
                            <th>Maks Anak</th>
                            <th>Fasilitas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($record->result() as $r): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $r->nama_tipe ?></td>
                            <td>Rp <?= number_format($r->harga_malam,0,',','.') ?></td>
                            <td><?= $r->maks_dewasa ?></td>
                            <td><?= $r->maks_anakanak ?></td>
                            <td><?= substr($r->fasilitas,0,80) ?>...</td>
                            <td>
                                <?= anchor('tipe_kamar/edit/'.$r->id_tipe,' Edit','class="btn btn-warning btn-xs"') ?>
                                <?= anchor('tipe_kamar/delete/'.$r->id_tipe,' Hapus','class="btn btn-danger btn-xs" onclick="return confirm(\'Yakin?\')"') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>