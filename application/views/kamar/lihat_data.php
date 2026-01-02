<div class="row">
    <div class="col-md-12">
        <h2 class="page-header">Data Kamar</h2>
        <a href="<?= site_url('kamar/post') ?>" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Tambah Kamar
        </a>
        <hr>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">Daftar Kamar</div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Kamar</th>
                                <th>Tipe Kamar</th>
                                <th>Harga per Malam</th>
                                <th>Lantai</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($record->result() as $r){ ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $r->nomor_kamar ?></td>
                                <td><?= $r->nama_tipe ?></td>
                                <td>Rp <?= number_format($r->harga_malam,0,',','.') ?></td> <!-- INI YANG BENAR -->
                                <td><?= $r->lantai ?></td>
                                <td>
                                    <span class="label label-<?= $r->status=='tersedia'?'success':'danger' ?>">
                                        <?= ucfirst($r->status) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= site_url('kamar/edit/'.$r->id_kamar) ?>" class="btn btn-warning btn-xs">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="<?= site_url('kamar/delete/'.$r->id_kamar) ?>" 
                                       onclick="return confirm('Yakin hapus?')" 
                                       class="btn btn-danger btn-xs">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>