<div class="card">
    <div class="card-header bg-success text-white">
        <h4>Laporan Pendapatan Harian</h4>
    </div>
    <div class="card-body">
        <form class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <input type="date" class="form-control" name="tanggal" value="<?= $tanggal ?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-8 text-right">

                    <!-- PDF TAB BARU -->
                    <a href="<?= site_url('laporan/harian?tanggal='.$tanggal.'&export=pdf') ?>" 
                       class="btn btn-danger btn-sm" target="_blank">PDF</a>

                    <!-- EXCEL TANPA target -->
                    <a href="<?= site_url('laporan/harian?tanggal='.$tanggal.'&export=excel') ?>" 
                       class="btn btn-success btn-sm">Excel</a>

                </div>
            </div>
        </form>

        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr><th>No</th><th>Kode</th><th>Tamu</th><th>Kamar</th><th>Metode</th><th>Jumlah</th></tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($record as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $r->kode_reservasi ?></td>
                    <td><?= $r->nama_lengkap ?></td>
                    <td><?= $r->nomor_kamar ?></td>
                    <td><?= $r->nama_metode ?></td>
                    <td align="right">Rp <?= number_format($r->jumlah_bayar,0,',','.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="bg-light font-weight-bold">
                    <td colspan="5" align="right">TOTAL</td>
                    <td align="right">Rp <?= number_format($total,0,',','.') ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
