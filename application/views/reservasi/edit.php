<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
        <?= $this->session->flashdata('error') ?>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header">
        <h5>Edit Reservasi - <?= $r->kode_reservasi ?></h5>
    </div>

    <div class="card-body">
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="submit" value="1">

            <div class="row">

                <!-- ========================================== -->
                <!-- KIRI -->
                <!-- ========================================== -->
                <div class="col-md-6">

                    <!-- TAMU -->
                    <div class="form-group">
                        <label>Tamu</label>
                        <select name="id_tamu" class="form-control" required>
                            <?php foreach($tamu as $t): ?>
                                <option value="<?= $t->id_tamu ?>" 
                                    <?= $t->id_tamu == $r->id_tamu ? 'selected' : '' ?>>
                                    <?= $t->nama_lengkap ?> (<?= $t->no_telepon ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- PAKET -->
                    <div class="form-group">
                        <label>Paket</label>
                        <select name="id_paket" id="id_paket_edit" class="form-control" required>
                            <?php foreach($paket as $p): ?>
                                <option value="<?= $p->id_paket ?>"
                                    data-hargapaket="<?= $p->harga_paket ?>"
                                    data-butuh="<?= $p->butuh_kamar ?>"
                                    <?= $p->id_paket == $r->id_paket ? 'selected' : '' ?>>
                                    <?= $p->nama_paket ?> (Rp <?= number_format($p->harga_paket,0,',','.') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- KAMAR -->
                    <div class="form-group" id="kamar_box_edit">
                        <label>Kamar</label>
                        <select name="id_kamar" id="id_kamar_edit" class="form-control">
                            <?php foreach($kamar as $k): ?>
                                <option value="<?= $k->id_kamar ?>"
                                    data-hargakamar="<?= $k->harga_malam ?>"
                                    <?= $k->id_kamar == $r->id_kamar ? 'selected' : '' ?>>
                                    <?= $k->nomor_kamar ?> - <?= $k->nama_tipe ?>
                                    (Rp <?= number_format($k->harga_malam,0,',','.') ?>/malam)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- CHECKIN / CHECKOUT -->
                    <div class="row">
                        <div class="col-md-6">
                            <label>Check In</label>
                            <input type="date" name="tgl_checkin" id="tgl_checkin_edit"
                                class="form-control" value="<?= $r->tgl_checkin ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label>Check Out</label>
                            <input type="date" name="tgl_checkout" id="tgl_checkout_edit"
                                class="form-control" value="<?= $r->tgl_checkout ?>" required>
                        </div>
                    </div>

                    <br>

                    <!-- TAMBAHAN MALAM -->
                    <div class="form-group">
                        <label>Tambahan Malam</label>
                        <input type="number" min="0" name="tambahan_malam" id="tambahan_malam"
                               value="<?= $r->tambahan_malam ?>" class="form-control">
                    </div>

                    <!-- METODE -->
                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <select name="id_metode" id="id_metode_edit" class="form-control">
                            <?php foreach($metode as $m): ?>
                                <option value="<?= $m->id_metode ?>"
                                    <?= $m->id_metode == $r->id_metode ? 'selected' : '' ?>>
                                    <?= $m->nama_metode ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- BUKTI SAAT INI -->
                    <?php if ($r->foto_bukti): ?>
                        <div class="form-group">
                            <label>Bukti Saat Ini</label><br>
                            <img src="<?= base_url('uploads/bukti/'.$r->foto_bukti) ?>" 
                                 width="200" class="img-thumbnail">
                            <br>
                            <a href="<?= site_url('reservasi/hapus_bukti/'.$r->id_reservasi) ?>"
                               class="btn btn-danger btn-sm mt-2"
                               onclick="return confirm('Hapus bukti pembayaran?')">Hapus Bukti</a>
                        </div>
                    <?php endif; ?>

                    <!-- UPLOAD BARU -->
                    <div id="bukti_container_edit" style="display:none;">
                        <label>Upload Bukti Baru</label>
                        <input type="file" name="foto_bukti" class="form-control" accept="image/*">
                    </div>

                </div>

                <!-- ========================================== -->
                <!-- KANAN -->
                <!-- ========================================== -->
                <div class="col-md-6">

                    <h5>Ringkasan Harga</h5>
                    <table class="table table-bordered table-sm">
                        <tr>
                            <th>Malam Awal</th>
                            <td id="sum_malam_awal_edit"><?= $r->jumlah_malam ?> malam</td>
                        </tr>
                        <tr>
                            <th>Tambahan Malam</th>
                            <td id="sum_tambahan_edit"><?= $r->tambahan_malam ?> malam</td>
                        </tr>
                        <tr>
                            <th>Total Malam</th>
                            <td id="sum_total_malam_edit"><?= $r->jumlah_malam + $r->tambahan_malam ?> malam</td>
                        </tr>
                        <tr>
                            <th>Harga Paket</th>
                            <td id="sum_harga_paket_edit">Rp <?= number_format($r->harga_paket ?? 0,0,',','.') ?></td>
                        </tr>
                        <tr>
                            <th>Harga Kamar / Malam</th>
                            <td id="sum_harga_kamar_edit">Rp <?= number_format($r->harga_malam ?? 0,0,',','.') ?></td>
                        </tr>
                        <tr>
                            <th>Total Harga</th>
                            <td id="sum_total_edit">
                                <strong>Rp <?= number_format($r->total_harga,0,',','.') ?></strong>
                            </td>
                        </tr>
                    </table>

                </div>

            </div>

            <button class="btn btn-primary">Update Reservasi</button>
            <a href="<?= site_url('reservasi') ?>" class="btn btn-secondary">Kembali</a>

        </form>
    </div>
</div>

<script>
function rp(x) {
    return "Rp " + new Intl.NumberFormat('id-ID').format(x);
}

// Fungsi visibilitas kamar berdasarkan paket
function updateKamarVisibility() {
    let paket = document.querySelector("#id_paket_edit option:checked");
    let butuh = paket ? Number(paket.dataset.butuh) : 0;

    if (butuh === 1) {
        document.getElementById("kamar_box_edit").style.display = "block";
        document.getElementById("id_kamar_edit").required = true;
    } else {
        document.getElementById("kamar_box_edit").style.display = "none";
        document.getElementById("id_kamar_edit").required = false;
        document.getElementById("id_kamar_edit").value = "";
    }
}

// Fungsi utama hitung ulang semua
function hitungEdit() {
    let checkinInput = document.getElementById("tgl_checkin_edit");
    let checkoutInput = document.getElementById("tgl_checkout_edit");
    let tambahanInput = document.getElementById("tambahan_malam");

    let checkin = checkinInput.value;
    let tambahan = tambahanInput.value === "" ? 0 : Number(tambahanInput.value);

    // Malam awal TETAP dari data awal (tidak dihitung dari tanggal lagi)
    let malamAwalText = document.getElementById("sum_malam_awal_edit").innerText;
    let malam_awal = parseInt(malamAwalText) || 0;

    let total_malam = malam_awal + tambahan;

    // Otomatis update Check Out berdasarkan Check In + total malam
    if (checkin && total_malam > 0) {
        let newCheckout = new Date(checkin);
        newCheckout.setDate(newCheckout.getDate() + total_malam);
        let yyyy = newCheckout.getFullYear();
        let mm = String(newCheckout.getMonth() + 1).padStart(2, '0');
        let dd = String(newCheckout.getDate()).padStart(2, '0');
        checkoutInput.value = yyyy + '-' + mm + '-' + dd;
    }

    // Ambil harga dari paket dan kamar
    let paket = document.querySelector("#id_paket_edit option:checked");
    let butuh = paket ? Number(paket.dataset.butuh) : 0;
    let hargaPaket = paket ? Number(paket.dataset.hargapaket) : 0;

    let hargaKamar = 0;
    if (butuh === 1) {
        let kamarOpt = document.querySelector("#id_kamar_edit option:checked");
        hargaKamar = kamarOpt ? Number(kamarOpt.dataset.hargakamar) : 0;
    }

    // Hitung total harga
    let total = butuh === 1 ? hargaPaket + (total_malam * hargaKamar) : hargaPaket;

    // Update ringkasan
    document.getElementById("sum_tambahan_edit").innerText = tambahan + " malam";
    document.getElementById("sum_total_malam_edit").innerText = total_malam + " malam";
    document.getElementById("sum_harga_paket_edit").innerText = rp(hargaPaket);
    document.getElementById("sum_harga_kamar_edit").innerText = rp(hargaKamar);
    document.getElementById("sum_total_edit").innerHTML = "<strong>" + rp(total) + "</strong>";
}

// Event listener untuk semua input yang mempengaruhi perhitungan
["tgl_checkin_edit", "tambahan_malam", "id_paket_edit", "id_kamar_edit"].forEach(id => {
    let el = document.getElementById(id);
    if (el) {
        el.addEventListener("change", () => {
            updateKamarVisibility();
            hitungEdit();
        });
        // Untuk input number, update saat ketik juga (real-time)
        if (id === "tambahan_malam") {
            el.addEventListener("input", hitungEdit);
        }
    }
});

// Event untuk metode pembayaran (tampil/sembunyi upload bukti)
document.getElementById("id_metode_edit").addEventListener("change", function() {
    let txt = this.options[this.selectedIndex].text.toLowerCase();
    document.getElementById("bukti_container_edit").style.display =
        txt.includes("tunai") ? "none" : "block";
});

// Jalankan saat halaman dimuat
updateKamarVisibility();
hitungEdit();
</script>