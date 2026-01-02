<h2 class="page-header">Tambah Metode Pembayaran</h2>

<form method="post" action="<?= site_url('metode_pembayaran/post') ?>">

    <div class="form-group">
        <label>Nama Metode Pembayaran</label>
        <input type="text" name="nama_metode" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Memerlukan Bukti Pembayaran?</label><br>
        <label class="checkbox-inline">
            <input type="checkbox" name="memerlukan_bukti" value="1"> Ya
        </label>
    </div>

    <button type="submit" name="submit" class="btn btn-success">
        <i class="fa fa-save"></i> Simpan
    </button>

    <a href="<?= site_url('metode_pembayaran') ?>" class="btn btn-default">
        Kembali
    </a>

</form>
