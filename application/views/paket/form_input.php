<div class="card shadow mb-4">
    <div class="card-header"><h5>Tambah Paket</h5></div>
    <div class="card-body">
        <form method="post">
            <input type="hidden" name="submit" value="1">

            <div class="form-group">
                <label>Nama Paket</label>
                <input type="text" name="nama_paket" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Jenis Paket</label>
                <select name="jenis_paket" class="form-control" required>
                    <option value="menginap">Menginap</option>
                    <option value="meeting">Meeting</option>
                    <option value="event">Event</option>
                    <option value="menginap_meeting">Menginap + Meeting</option>
                </select>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" required></textarea>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <label>Harga Paket</label>
                    <input type="number" name="harga_paket" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label>Durasi (Hari)</label>
                    <input type="number" name="durasi_hari" value="1" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label>Butuh Kamar?</label>
                    <select name="butuh_kamar" class="form-control">
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </div>
            </div>

            <br>
            <button class="btn btn-success">Simpan</button>
            <a href="<?= site_url('paket') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
