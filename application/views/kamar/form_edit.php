<div class="row">
    <div class="col-md-12">
        <h3 class="page-header">Edit Kamar: <?= $record['nomor_kamar'] ?></h3>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="panel panel-warning">
            <div class="panel-heading">Form Edit Kamar</div>
            <div class="panel-body">
                <?= form_open('kamar/edit') ?>
                <input type="hidden" name="id" value="<?= $record['id_kamar'] ?>">

                <div class="form-group">
                    <label>Nomor Kamar</label>
                    <input type="text" name="nomor_kamar" value="<?= $record['nomor_kamar'] ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Tipe Kamar</label>
                    <select name="id_tipe" class="form-control" required>
                        <?php foreach($tipe_kamar as $t): ?>
                            <option value="<?= $t->id_tipe ?>" <?= $t->id_tipe == $record['id_tipe'] ? 'selected' : '' ?>>
                                <?= $t->nama_tipe ?> - Rp <?= number_format($t->harga_malam,0,',','.') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Lantai</label>
                    <input type="number" name="lantai" value="<?= $record['lantai'] ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="tersedia" <?= $record['status']=='tersedia'?'selected':'' ?>>Tersedia</option>
                        <option value="perbaikan" <?= $record['status']=='perbaikan'?'selected':'' ?>>Perbaikan</option>
                        <option value="ditempati" <?= $record['status']=='ditempati'?'selected':'' ?>>Ditempati</option>
                        <option value="kotor" <?= $record['status']=='kotor'?'selected':'' ?>>Kotor</option>
                    </select>
                </div>

                <button type="submit" name="submit" class="btn btn-warning">Update Kamar</button>
                <?= anchor('kamar', 'Kembali', 'class="btn btn-default"') ?>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>