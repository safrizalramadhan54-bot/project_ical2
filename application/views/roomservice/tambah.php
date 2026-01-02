<!-- application/views/roomservice/tambah.php -->
<div class="card">
    <div class="card-header bg-primary text-white">
        <h4><i class="fa fa-plus"></i> Tambah Menu Room Service</h4>
    </div>
    <div class="card-body">

        <?= form_open('roomservice/tambah') ?>

        <div class="form-group">
            <label>Nama Menu</label>
            <input type="text" name="nama_menu" class="form-control" 
                   placeholder="Contoh: Nasi Goreng Spesial" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <option value="">- Pilih Kategori -</option>
                <option value="makanan">Makanan</option>
                <option value="minuman">Minuman</option>
                <option value="dessert">Dessert / Snack</option>
                <option value="lainnya">Lainnya</option>
            </select>
        </div>

        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" 
                   min="1000" placeholder="Contoh: 25000" required>
        </div>

        <hr>
        <button type="submit" name="submit" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i> Simpan Menu
        </button>
        <a href="<?= site_url('roomservice') ?>" class="btn btn-secondary btn-lg">
            Kembali
        </a>

        <?= form_close() ?>
    </div>
</div>