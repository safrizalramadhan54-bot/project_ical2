<div class="row">
    <div class="col-md-12">
        <h3 class="page-header">Tambah Tipe Kamar Baru</h3>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="panel panel-primary">
            <div class="panel-heading">Form Input Tipe Kamar</div>
            <div class="panel-body">
                <?= form_open('tipe_kamar/post') ?>

                <div class="form-group">
                    <label>Nama Tipe Kamar</label>
                    <input type="text" name="nama_tipe" class="form-control" placeholder="contoh: Deluxe" required>
                </div>

                <div class="form-group">
                    <label>Harga per Malam (Rp)</label>
                    <input type="number" name="harga_malam" class="form-control" placeholder="500000" required>
                </div>

                <div class="form-group">
                    <label>Maksimal Dewasa</label>
                    <input type="number" name="maks_dewasa" value="2" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Maksimal Anak-anak</label>
                    <input type="number" name="maks_anakanak" value="1" class="form-control">
                </div>

                <div class="form-group">
                    <label>Fasilitas</label>
                    <textarea name="fasilitas" class="form-control" rows="4" placeholder="AC, TV, WiFi, Breakfast..."></textarea>
                </div>

                <button type="submit" name="submit" class="btn btn-success">
                    Simpan Tipe Kamar
                </button>
                <?= anchor('tipe_kamar', 'Kembali', 'class="btn btn-default"') ?>

                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>