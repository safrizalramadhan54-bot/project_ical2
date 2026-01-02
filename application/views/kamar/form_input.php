<div class="row">
    <div class="col-md-12">
        <h3 class="page-header">Tambah Kamar Baru</h3>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="panel panel-primary">
            <div class="panel-heading">Form Tambah Kamar</div>
            <div class="panel-body">
                <?= form_open('kamar/post') ?>

                <div class="form-group">
                    <label>Nomor Kamar</label>
                    <input type="text" name="nomor_kamar" class="form-control" placeholder="contoh: 101" required>
                </div>

                <div class="form-group">
                    <label>Tipe Kamar</label>
                    <select name="id_tipe" class="form-control" required>
                        <option value="">-- Pilih Tipe Kamar --</option>
                        <?php foreach($tipe_kamar as $t): ?>
                            <option value="<?= $t->id_tipe ?>"><?= $t->nama_tipe ?> - Rp <?= number_format($t->harga_malam,0,',','.') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Lantai</label>
                    <input type="number" name="lantai" value="1" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Status Awal</label>
                    <select name="status" class="form-control">
                        <option value="tersedia">Tersedia</option>
                        <option value="perbaikan">Perbaikan</option>
                    </select>
                </div>

                <button type="submit" name="submit" class="btn btn-success">Simpan Kamar</button>
                <?= anchor('kamar', 'Kembali', 'class="btn btn-default"') ?>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>