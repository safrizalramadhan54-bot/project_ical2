<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-primary">Daftar Kerusakan Kamar</h5>
        <a href="<?= site_url('transaksi_kerusakan/tambah') ?>" class="btn btn-success btn-sm">
            <i class="fas fa-plus"></i> Laporkan Kerusakan
        </a>
    </div>

    <div class="card-body">
        <?= $this->session->flashdata('sukses')
            ? '<div class="alert alert-success">'.$this->session->flashdata('sukses').'</div>'
            : '' ?>

        <?= $this->session->flashdata('error')
            ? '<div class="alert alert-danger">'.$this->session->flashdata('error').'</div>'
            : '' ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable">
                <thead class="thead-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Kamar</th>
                        <th>Kategori</th>
                        <th>Barang Rusak</th>
                        <th>Jumlah</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Foto</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($record as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d-m-Y', strtotime($r->tanggal)) ?></td>
                        <td><strong><?= $r->nomor_kamar ?: '-' ?></strong></td>
                        <td><?= $r->nama_kategori ?></td>
                        <td><?= $r->nama_barang ?></td>
                        <td><?= $r->jumlah ?></td>

                        <!-- TOTAL BIAYA -->
                        <td>
                            <?php if ($r->total_biaya === NULL): ?>
                                <span class="text-muted">-</span>
                            <?php else: ?>
                                <strong>Rp <?= number_format($r->total_biaya, 0, ',', '.') ?></strong>
                            <?php endif; ?>
                        </td>

                        <!-- STATUS -->
                        <td>
                            <?php if ($r->status == 'laporan_baru'): ?>
                                <span class="badge badge-warning">Laporan Baru</span>
                            <?php elseif ($r->status == 'sedang_diperbaiki'): ?>
                                <span class="badge badge-primary">Sedang Diperbaiki</span>
                            <?php else: ?>
                                <span class="badge badge-success">Selesai</span>
                            <?php endif; ?>
                        </td>

                        <!-- FOTO -->
                        <td class="text-center">
                            <?php if ($r->foto): ?>
                                <a href="<?= base_url('upload/kerusakan/'.$r->foto) ?>" target="_blank">
                                    <img src="<?= base_url('upload/kerusakan/'.$r->foto) ?>"
                                         width="70" class="img-thumbnail">
                                </a>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>

                        <!-- AKSI -->
                        <td class="text-center">
                            <a href="<?= site_url('transaksi_kerusakan/edit/'.$r->id_transaksi) ?>"
                               class="btn btn-warning btn-sm">
                               Edit
                            </a>
                            <a href="<?= site_url('transaksi_kerusakan/hapus/'.$r->id_transaksi) ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus data ini?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
