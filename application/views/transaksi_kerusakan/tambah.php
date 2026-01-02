<div class="card">
    <div class="card-header bg-primary text-white">
        <h4>Laporkan Kerusakan Baru</h4>
    </div>
    <div class="card-body">
        <?=form_open_multipart()?>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Kamar <span class="text-danger">*</span></label>
                    <select name="id_kamar" class="form-control" required>
                        <option value="">- Pilih Kamar -</option>
                        <?php foreach($kamar as $k): ?>
                            <option value="<?=$k->id_kamar?>"><?=$k->nomor_kamar?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Jenis Kerusakan <span class="text-danger">*</span></label>
                    <select name="id_kategori" class="form-control" required>
                        <option value="">- Pilih -</option>
                        <?php foreach($kategori as $k): ?>
                            <option value="<?=$k->id_kategori?>"><?=$k->nama_kategori?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Nama Barang / Kerusakan</label>
            <input type="text" name="nama_barang" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="jumlah" value="1" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Foto Bukti Kerusakan (Opsional)</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block">KIRIM LAPORAN</button>
        <?=form_close()?>
    </div>
</div>