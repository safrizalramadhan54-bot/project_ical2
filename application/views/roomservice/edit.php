<!-- application/views/roomservice/edit.php -->
<div class="card">
    <div class="card-header bg-warning text-dark">
        <h4><i class="fa fa-edit"></i> Edit Menu Room Service</h4>
    </div>
    <div class="card-body">

        <?= form_open('roomservice/edit/'.$row['id_menu']) ?>

        <div class="form-group">
            <label>Nama Menu</label>
            <input type="text" name="nama_menu" class="form-control" 
                   value="<?= $row['nama_menu'] ?>" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <option value="makanan"   <?= $row['kategori']=='makanan' ? 'selected' : '' ?>>Makanan</option>
                <option value="minuman"   <?= $row['kategori']=='minuman' ? 'selected' : '' ?>>Minuman</option>
                <option value="dessert"   <?= $row['kategori']=='dessert' ? 'selected' : '' ?>>Dessert / Snack</option>
                <option value="lainnya"   <?= $row['kategori']=='lainnya' ? 'selected' : '' ?>>Lainnya</option>
            </select>
        </div>

        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" 
                   value="<?= $row['harga'] ?>" min="1000" required>
        </div>

        <hr>
        <button type="submit" name="submit" class="btn btn-primary btn-lg">
            <i class="fa fa-save"></i> Update Menu
        </button>
        <a href="<?= site_url('roomservice') ?>" class="btn btn-secondary btn-lg">
            Kembali
        </a>

        <?= form_close() ?>
    </div>
</div>