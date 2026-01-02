<div class="card">
    <div class="card-header bg-info text-white">
        <h4>Daftar Transaksi Room Service</h4>
    </div>

    <div class="card-body">

        <a href="<?= site_url('transaksi_roomservice/tambah') ?>" 
           class="btn btn-success mb-3">
            + Tambah Pesanan
        </a>

        <?php if($this->session->flashdata('sukses')): ?>
            <div class="alert alert-success alert-dismissible">
                <?= $this->session->flashdata('sukses') ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php endif; ?>

        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kamar</th>
                    <th>Menu</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no=1; foreach($record as $r): ?>

                    <?php
                    // Ambil tanggal dengan fallback: tgl_pesan -> created_at -> tanggal -> null
                    $raw_date = null;
                    if (isset($r->tgl_pesan) && !empty($r->tgl_pesan)) {
                        $raw_date = $r->tgl_pesan;
                    } elseif (isset($r->created_at) && !empty($r->created_at)) {
                        $raw_date = $r->created_at;
                    } elseif (isset($r->tanggal) && !empty($r->tanggal)) {
                        $raw_date = $r->tanggal;
                    }

                    // Format tanggal kalau ada, kalau tidak tampil '-'
                    $display_date = '-';
                    if ($raw_date) {
                        // coba parse, jika gagal tetap tampil '-'
                        $ts = strtotime($raw_date);
                        if ($ts !== false && $ts > 0) {
                            $display_date = date('d/m/Y H:i', $ts);
                        } else {
                            // kalau raw_date tidak dalam format timestamp, tampil apa adanya
                            $display_date = $raw_date;
                        }
                    }
                    ?>

                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $display_date ?></td>
                        <td><?= isset($r->nomor_kamar) && $r->nomor_kamar ? $r->nomor_kamar : 'Walk-in' ?></td>
                        <td><?= isset($r->nama_menu) ? $r->nama_menu : '-' ?></td>
                        <td><?= isset($r->jumlah) ? $r->jumlah : '-' ?>x</td>
                        <td>Rp <?= isset($r->total) ? number_format($r->total,0,',','.') : '0' ?></td>

                        <td>
                            <a href="<?= site_url('transaksi_roomservice/edit/'.$r->id_transaksi) ?>" 
                               class="btn btn-sm btn-warning">
                                <i class="fa fa-edit"></i>
                            </a>

                            <a href="<?= site_url('transaksi_roomservice/hapus/'.$r->id_transaksi) ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin hapus pesanan ini?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>
