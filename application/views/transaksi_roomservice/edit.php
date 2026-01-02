<div class="card">
    <div class="card-body">

        <form action="<?= site_url('transaksi_roomservice/edit/'.$row->id_transaksi) ?>" method="post">

            <div class="form-group">
                <label>Kamar</label>
                <select name="id_kamar" class="form-control">
                    <option value="">- Walk-in -</option>
                    <?php foreach($kamar as $k): ?>
                        <option value="<?= $k->id_kamar ?>"
                            <?= ($row->id_kamar == $k->id_kamar ? 'selected' : '') ?>>
                            <?= $k->nomor_kamar ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Menu</label>
                <select name="id_menu" id="menu" class="form-control" required onchange="hitung()">
                    <option value="">- Pilih Menu -</option>
                    <?php foreach($menu as $m): ?>
                        <option value="<?= $m->id_menu ?>" data-harga="<?= $m->harga ?>"
                            <?= ($row->id_menu == $m->id_menu ? 'selected' : '') ?>>
                            <?= $m->nama_menu ?> - Rp <?= number_format($m->harga,0,',','.') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" id="jumlah" name="jumlah"
                       value="<?= $row->jumlah ?>" min="1"
                       class="form-control" onchange="hitung()">
            </div>

            <div class="form-group">
                <label>Total</label>
                <input type="text" id="total" class="form-control" readonly>
            </div>

            <button type="submit" name="submit" class="btn btn-warning btn-lg">UPDATE</button>
            <a href="<?= site_url('transaksi_roomservice') ?>" class="btn btn-secondary btn-lg">Kembali</a>

        </form>
    </div>
</div>

<script>
function hitung(){
    let harga = document.querySelector('#menu option:checked').dataset.harga || 0;
    let jumlah = document.getElementById('jumlah').value;
    document.getElementById('total').value =
        'Rp ' + (harga * jumlah).toLocaleString('id-ID');
}
hitung();
</script>
