<div class="card shadow mb-4">
    <div class="card-header bg-info text-white">
        <h4 class="m-0">Laporan Pendapatan Periode</h4>
    </div>
    <div class="card-body">
        <form method="post" class="mb-4">
            <div class="row">
                <div class="col-md-3">
                    <label>Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control" value="<?= @$dari ?>" required>
                </div>
                <div class="col-md-3">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control" value="<?= @$sampai ?>" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="lihat" class="btn btn-primary btn-block mt-4">Lihat</button>
                </div>

                <!-- PDF TAB BARU -->
                <div class="col-md-2">
                    <button type="submit" name="export" value="pdf" 
                            class="btn btn-danger btn-block mt-4" formtarget="_blank">
                        PDF
                    </button>
                </div>

                <!-- EXCEL TANPA TAB BARU -->
                <div class="col-md-2">
                    <button type="submit" name="export" value="excel" 
                            class="btn btn-success btn-block mt-4">
                        Excel
                    </button>
                </div>
            </div>
        </form>

        <?php if(isset($record)): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th><th>Kode</th><th>Tamu</th><th>Kamar</th><th>Tanggal Bayar</th><th class="text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($record as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $r->kode_reservasi ?></td>
                        <td><?= $r->nama_lengkap ?></td>
                        <td><?= $r->nomor_kamar ?></td>
                        <td><?= date('d/m/Y', strtotime($r->tgl_bayar)) ?></td>
                        <td class="text-right">Rp <?= number_format($r->jumlah_bayar,0,',','.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="bg-light font-weight-bold">
                        <td colspan="5" class="text-right">TOTAL PERIODE</td>
                        <td class="text-right">Rp <?= number_format($total,0,',','.') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
