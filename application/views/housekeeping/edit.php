<div class="card">
    <div class="card-header bg-warning text-white">
        <h4>Edit Transaksi Housekeeping</h4>
    </div>

    <div class="card-body">

        <?php if($this->session->flashdata('sukses')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $this->session->flashdata('sukses') ?>
                <button type="button" class="close" data-dismiss="alert">×</button>
            </div>
        <?php endif; ?>

        <?= form_open('housekeeping/edit/'.$row->id_hk) ?>

        <div class="form-group">
            <label>Kamar</label>
            <select name="id_kamar" class="form-control" required>
                <?php foreach($kamar as $k): ?>
                    <option value="<?= $k->id_kamar ?>" 
                        <?= $row->id_kamar == $k->id_kamar ? 'selected' : '' ?>>
                        <?= $k->nomor_kamar ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Petugas</label>
            <select name="id_petugas" class="form-control" required>
                <?php foreach($petugas as $p): ?>
                    <option value="<?= $p->id_petugas ?>" 
                        <?= $row->id_petugas == $p->id_petugas ? 'selected' : '' ?>>
                        <?= $p->nama ?> (<?= ucfirst($p->shift) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="perlu perbaikan" 
                    <?= $row->status=='perlu perbaikan'?'selected':'' ?>>
                    Perlu Perbaikan
                </option>

                <option value="sedang dibersihkan" 
                    <?= $row->status=='sedang dibersihkan'?'selected':'' ?>>
                    Sedang Dibersihkan
                </option>

                <option value="sudah dibersihkan" 
                    <?= $row->status=='sudah dibersihkan'?'selected':'' ?>>
                    Sudah Dibersihkan
                </option>
            </select>
        </div>

        <div class="form-group">
            <label>Keluhan</label>
            <textarea name="keluhan" class="form-control" rows="3"><?= $row->keluhan ?></textarea>
        </div>

        <div class="form-group">
            <label>Catatan</label>
            <textarea name="catatan" class="form-control" rows="3"><?= $row->catatan ?></textarea>
        </div>

        <button type="submit" class="btn btn-warning btn-lg">UPDATE</button>
        <a href="<?= site_url('housekeeping') ?>" class="btn btn-secondary btn-lg">Kembali</a>

        <?= form_open() ?>
    </div>
</div>
