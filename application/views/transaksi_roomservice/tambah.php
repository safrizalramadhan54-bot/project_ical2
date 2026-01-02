<div class="card">
    <div class="card-body">

        <?= form_open('transaksi_roomservice/tambah', ['method' => 'post']) ?>

        <div class="form-group">
            <label>Kamar</label>
            <select name="id_kamar" class="form-control">
                <option value="">- Walk-in -</option>
                <?php foreach($kamar as $k): ?>
                    <option value="<?= $k->id_kamar ?>"><?= $k->nomor_kamar ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Menu</label>
            <select name="id_menu" id="menu" class="form-control" onchange="hitung()" required>
                <option value="">- Pilih Menu -</option>
                <?php foreach($menu as $m): ?>
                    <option value="<?= $m->id_menu ?>" data-harga="<?= $m->harga ?>">
                        <?= $m->nama_menu ?> - Rp <?= number_format($m->harga,0,',','.') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" id="jumlah" name="jumlah" class="form-control" 
                   value="1" min="1" onchange="hitung()">
        </div>

        <div class="form-group">
            <label>Total</label>
            <input type="text" id="total" class="form-control font-weight-bold" readonly>
        </div>

        <button type="submit" name="submit" class="btn btn-success btn-lg">SIMPAN</button>
        <a href="<?= site_url('transaksi_roomservice') ?>" class="btn btn-secondary btn-lg">Kembali</a>

        <?= form_close() ?>
    </div>
</div>

<script>
function hitung(){
    let harga = document.querySelector('#menu option:checked').dataset.harga || 0;
    let jumlah = document.getElementById('jumlah').value;
    document.getElementById('total').value =
        'Rp ' + (harga * jumlah).toLocaleString('id-ID');
}
</script>
