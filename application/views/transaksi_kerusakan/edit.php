<div class="card shadow mb-4">
    <div class="card-header bg-warning text-dark">
        <h5 class="m-0">Proses Perbaikan Kerusakan - ID #<?= $row->id_transaksi ?></h5>
    </div>

    <div class="card-body">
        <?= form_open_multipart() ?>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Kamar</label>
                    <select name="id_kamar" class="form-control" required>
                        <option value="">- Pilih Kamar -</option>
                        <?php foreach ($kamar as $k): ?>
                            <option value="<?= $k->id_kamar ?>"
                                <?= ($row->id_kamar == $k->id_kamar) ? 'selected' : '' ?>>
                                <?= $k->nomor_kamar ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Kategori Kerusakan</label>
                    <select name="id_kategori" class="form-control" required>
                        <option value="">- Pilih -</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k->id_kategori ?>"
                                <?= ($row->id_kategori == $k->id_kategori) ? 'selected' : '' ?>>
                                <?= $k->nama_kategori ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Nama Barang Rusak</label>
            <input type="text" name="nama_barang"
                   value="<?= $row->nama_barang ?>"
                   class="form-control" required>
        </div>

        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="jumlah"
                   value="<?= $row->jumlah ?>"
                   class="form-control" required>
        </div>

        <hr>
        <h5>Proses Perbaikan</h5>

        <div class="form-group">
            <label>Petugas</label>
            <select name="id_petugas" class="form-control">
                <option value="">- Belum Ditugaskan -</option>
                <?php foreach ($petugas as $p): ?>
                    <option value="<?= $p->id_petugas ?>"
                        <?= ($row->id_petugas == $p->id_petugas) ? 'selected' : '' ?>>
                        <?= $p->nama ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Status Perbaikan</label>
            <select name="status" class="form-control" required>
                <option value="laporan_baru" <?= $row->status=='laporan_baru'?'selected':'' ?>>
                    Laporan Baru
                </option>
                <option value="sedang_diperbaiki" <?= $row->status=='sedang_diperbaiki'?'selected':'' ?>>
                    Sedang Diperbaiki
                </option>
                <option value="sudah_diperbaiki" <?= $row->status=='sudah_diperbaiki'?'selected':'' ?>>
                    Sudah Diperbaiki
                </option>
            </select>
        </div>

        <!-- TOTAL BIAYA (CUMA ADA DI EDIT) -->
        <div class="form-group">
            <label>Total Biaya Perbaikan</label>
            <input type="text"
                   name="total_biaya"
                   class="form-control"
                   value="<?= $row->total_biaya ? number_format($row->total_biaya,0,',','.') : '' ?>"
                   placeholder="Contoh: 250000">
            <small class="text-muted">
                Kosongkan jika belum ada biaya
            </small>
        </div>

        <div class="form-group">
            <label>Foto Setelah Diperbaiki</label>
            <input type="file" name="foto_perbaikan" class="form-control">

            <?php if ($row->foto_perbaikan): ?>
                <div class="mt-3">
                    <strong>Foto saat ini:</strong><br>
                    <img src="<?= base_url('upload/kerusakan/'.$row->foto_perbaikan) ?>"
                         width="300" class="img-thumbnail">
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-warning btn-lg btn-block">
            UPDATE PERBAIKAN
        </button>
        <a href="<?= site_url('transaksi_kerusakan') ?>"
           class="btn btn-secondary btn-block mt-2">
           Kembali
        </a>

        <?= form_close() ?>
    </div>
</div>
