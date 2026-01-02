<h3>Tambah Petugas Housekeeping</h3>
<form method="post">
    <div class="form-group">
        <label>Nama Petugas</label>
        <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Shift</label>
        <select name="shift" class="form-control" required>
            <option value="pagi">Pagi</option>
            <option value="siang">Siang</option>
            <option value="malam">Malam</option>
        </select>
    </div>
    <button type="submit" name="submit" value="1" class="btn btn-primary">Simpan</button>
    <a href="<?= site_url('petugas') ?>" class="btn btn-default">Kembali</a>
</form>
