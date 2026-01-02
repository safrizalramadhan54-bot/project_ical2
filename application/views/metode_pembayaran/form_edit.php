<h2 class="page-header">Edit Metode Pembayaran</h2>

<form method="post" action="<?= site_url('metode_pembayaran/edit/'.$row['id_metode']) ?>">

    <input type="hidden" name="id" value="<?= $row['id_metode'] ?>">

    <div class="form-group">
        <label>Nama Metode Pembayaran</label>
        <input type="text" name="nama_metode" class="form-control"
               value="<?= $row['nama_metode'] ?>" required>
    </div>

    <div class="form-group">
        <label>Memerlukan Bukti Pembayaran?</label><br>

        <!-- FIX: mengirim nilai 0 jika tidak dicentang -->
        <input type="hidden" name="memerlukan_bukti" value="0">

        <label class="checkbox-inline">
            <input type="checkbox" name="memerlukan_bukti" value="1"
                <?= $row['memerlukan_bukti'] == 1 ? 'checked' : '' ?>>
            Ya
        </label>
    </div>

    <button type="submit" name="submit" class="btn btn-primary">
        <i class="fa fa-save"></i> Update
    </button>

    <a href="<?= site_url('metode_pembayaran') ?>" class="btn btn-default">
        Kembali
    </a>

</form>
