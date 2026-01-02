<div class="row">
    <div class="col-md-12">
        <h2 class="page-header">Master Tamu / Pelanggan</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <?= anchor('tamu/post',' Tambah Tamu Baru', 'class="btn btn-success btn-sm"') ?>
            </div>
            <div class="panel-body">
                <table class="table table-striped table-bordered" id="dataTables-example">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIK / Passport</th>
                            <th>Nama Lengkap</th>
                            <th>No Telepon</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($record->result() as $r): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $r->nik_atau_passport ?></td>
                            <td><?= $r->nama_lengkap ?></td>
                            <td><?= $r->no_telepon ?></td>
                            <td><?= $r->email ?: '-' ?></td>
                            <td>
                                <?= anchor('tamu/edit/'.$r->id_tamu,' Edit','class="btn btn-warning btn-xs"') ?>
                                <?= anchor('tamu/delete/'.$r->id_tamu,' Hapus','class="btn btn-danger btn-xs" onclick="return confirm(\'Yakin hap1us tamu ini?\')"') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>