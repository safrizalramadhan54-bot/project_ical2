<div class="card shadow mb-4">
    <div class="card-header">
        <h5>Edit Paket</h5>
    </div>

    <div class="card-body">
        <form method="post">
            <input type="hidden" name="submit" value="1">
            <input type="hidden" name="id" value="<?= $record['id_paket'] ?>">

            <!-- NAMA PAKET -->
            <div class="form-group">
                <label>Nama Paket</label>
                <input type="text" name="nama_paket" class="form-control"
                       value="<?= $record['nama_paket'] ?>" required>
            </div>

            <!-- JENIS PAKET -->
            <div class="form-group">
                <label>Jenis Paket</label>
                <select name="jenis_paket" class="form-control" required>
                    <option value="menginap" <?= $record['jenis_paket']=='menginap'?'selected':'' ?>>Menginap</option>
                    <option value="meeting" <?= $record['jenis_paket']=='meeting'?'selected':'' ?>>Meeting</option>
                    <option value="event" <?= $record['jenis_paket']=='event'?'selected':'' ?>>Event</option>
                    <option value="menginap_meeting" <?= $record['jenis_paket']=='menginap_meeting'?'selected':'' ?>>
                        Menginap + Meeting
                    </option>
                </select>
            </div>

            <!-- DESKRIPSI -->
            <div class="form-group">
                <label>Deskripsi Paket</label>
                <textarea name="deskripsi" class="form-control" rows="3" required><?= $record['deskripsi'] ?></textarea>
            </div>

            <div class="row">
                <!-- HARGA -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Harga Paket</label>
                        <input type="number" name="harga_paket" class="form-control"
                               value="<?= $record['harga_paket'] ?>" required>
                    </div>
                </div>

                <!-- DURASI -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Durasi (Hari)</label>
                        <input type="number" name="durasi_hari" class="form-control"
                               value="<?= $record['durasi_hari'] ?>" required>
                    </div>
                </div>

                <!-- BUTUH KAMAR -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Butuh Kamar?</label>
                        <select name="butuh_kamar" class="form-control">
                            <option value="1" <?= $record['butuh_kamar']==1?'selected':'' ?>>Ya</option>
                            <option value="0" <?= $record['butuh_kamar']==0?'selected':'' ?>>Tidak</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- STATUS -->
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="aktif" <?= $record['status']=='aktif'?'selected':'' ?>>Aktif</option>
                    <option value="nonaktif" <?= $record['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= site_url('paket') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
