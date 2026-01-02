<div class="row">
    <div class="col-md-12">
        <h3 class="page-header">Edit Tipe Kamar</h3>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="panel panel-warning">
            <div class="panel-heading">Form Edit Tipe Kamar</div>
            <div class="panel-body">
                <?= form_open('tipe_kamar/edit') ?>
                <input type="hidden" name="id" value="<?= $record['id_tipe'] ?>">

                <div class="form-group">
                    <label>Nama Tipe Kamar</label>
                    <input type="text" name="nama_tipe" value="<?= $record['nama_tipe'] ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Harga per Malam (Rp)</label>
                    <input type="number" name="harga_malam" value="<?= $record['harga_malam'] ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Maksimal Dewasa</label>
                    <input type="number" name="maks_dewasa" value="<?= $record['maks_dewasa'] ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Maksimal Anak-anak</label>
                    <input type="number" name="maks_anakanak" value="<?= $record['maks_anakanak'] ?>" class="form-control">
                </div>

                <div class="form-group">
                    <label>Fasilitas</label>
                    <textarea name="fasilitas" class="form-control" rows="4"><?= $record['fasilitas'] ?></textarea>
                </div>

                <button type="submit" name="submit" class="btn btn-warning">
                    Update Tipe Kamar
                </button>
                <?= anchor('tipe_kamar', 'Kembali', 'class="btn btn-default"') ?>

                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>