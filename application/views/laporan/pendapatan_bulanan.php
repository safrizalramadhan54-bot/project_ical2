<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h4 class="m-0">Laporan Pendapatan Bulanan</h4>
    </div>
    <div class="card-body">
        <form class="mb-4">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label>Pilih Bulan</label>
                    <input type="month" name="bulan" class="form-control" value="<?= $bulan ?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-8 text-right">
                    <!-- PDF (detail transaksi, buka tab baru) -->
                    <a href="<?= site_url('laporan/bulanan?bulan='.$bulan.'&export=pdf') ?>" 
                       class="btn btn-danger" target="_blank">
                        <i class="fa fa-file-pdf"></i> PDF
                    </a>

                    <!-- Excel (detail transaksi, download langsung) -->
                    <a href="<?= site_url('laporan/bulanan?bulan='.$bulan.'&export=excel') ?>" 
                       class="btn btn-success">
                        <i class="fa fa-file-excel"></i> Excel
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Tamu</th>
                        <th>Kamar</th>
                        <th>Metode</th>
                        <th class="text-right">Jumlah</th>
                        <th>Tanggal Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($record)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Tidak ada data pendapatan pada bulan ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach($record as $r): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $r->kode_reservasi ?></td>
                            <td><?= $r->nama_lengkap ?></td>
                            <td><?= $r->nomor_kamar ?: '-' ?></td>
                            <td><?= $r->nama_metode ?></td>
                            <td class="text-right">Rp <?= number_format($r->jumlah_bayar, 0, ',', '.') ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($r->tgl_bayar)) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr class="bg-light font-weight-bold">
                        <td colspan="5" class="text-right">TOTAL BULAN <?= strtoupper(date('F Y', strtotime($bulan . '-01'))) ?></td>
                        <td class="text-right">Rp <?= number_format($total_bulan, 0, ',', '.') ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>