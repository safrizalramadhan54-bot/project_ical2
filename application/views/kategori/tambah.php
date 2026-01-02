<h3>Tambah Kategori Kerusakan</h3>

<form method="post">
    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" class="form-control" required>
    </div>

    <button type="submit" name="submit" value="1" class="btn btn-primary">Simpan</button>
    <a href="<?= site_url('kategori') ?>" class="btn btn-default">Kembali</a>
</form>
