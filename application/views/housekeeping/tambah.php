<div class="card">
    <div class="card-header bg-primary text-white">
        <h4><i class="fa fa-plus"></i> Tambah Transaksi / Aduan Housekeeping</h4>
    </div>

    <div class="card-body">
        <?= form_open('housekeeping/tambah') ?>

        <div class="form-group">
            <label>Kamar</label>
            <select name="id_kamar" class="form-control" required>
                <option value="">- Pilih Kamar -</option>
                <?php foreach($kamar as $k): ?>
                    <option value="<?= $k->id_kamar ?>">
                        <?= $k->nomor_kamar ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Keluhan / Permintaan Tamu</label>
            <textarea name="keluhan" class="form-control" rows="3" required></textarea>
        </div>

        <div class="form-group">
            <label>Petugas Housekeeping</label>
            <select name="id_petugas" class="form-control" required>
                <option value="">- Pilih Petugas -</option>
                <?php foreach($petugas as $p): ?>
                    <option value="<?= $p->id_petugas ?>">
                        <?= $p->nama ?> (Shift: <?= ucfirst($p->shift) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal</label>
            <input type="datetime-local" name="tanggal" 
                   class="form-control"
                   value="<?= date('Y-m-d\TH:i') ?>" required>
        </div>

        <div class="form-group">
            <label>Status Pembersihan</label>
            <select name="status" class="form-control" required>
                <option value="sedang dibersihkan">Sedang Dibersihkan</option>
                <option value="sudah dibersihkan">Sudah Dibersihkan</option>
                <option value="perlu perbaikan">Perlu Perbaikan</option>
            </select>
        </div>

        <div class="form-group">
            <label>Catatan Petugas (Opsional)</label>
            <textarea name="catatan" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-success btn-lg">Simpan</button>
        <a href="<?= site_url('housekeeping') ?>" class="btn btn-secondary btn-lg">Kembali</a>

        <?= form_close() ?>
    </div>
</div>
