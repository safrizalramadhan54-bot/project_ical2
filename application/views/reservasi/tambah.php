<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
<?php endif; ?>

<?php if ($this->session->flashdata('sukses')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('sukses') ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header bg-success text-white">
        <h5 class="m-0">Tambah Reservasi Baru</h5>
    </div>

    <div class="card-body">
        <form method="post" enctype="multipart/form-data" id="formReservasi">
            <input type="hidden" name="submit" value="1">

            <div class="row">

                <!-- ======================= KIRI ======================= -->
                <div class="col-md-6">

                    <!-- TAMU -->
                    <div class="form-group">
                        <label>Tamu <span class="text-danger">*</span></label>
                        <select name="id_tamu" class="form-control" required>
                            <option value="">-- Pilih Tamu --</option>
                            <?php foreach($tamu as $t): ?>
                                <option value="<?= $t->id_tamu ?>">
                                    <?= htmlspecialchars($t->nama_lengkap) ?> (<?= htmlspecialchars($t->no_telepon) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- PAKET -->
                    <div class="form-group">
                        <label>Paket <span class="text-danger">*</span></label>
                        <select name="id_paket" id="id_paket" class="form-control" required>
                            <option value="">-- Pilih Paket --</option>
                            <?php foreach($paket as $p): ?>
                                <option value="<?= $p->id_paket ?>"
                                    data-harga="<?= $p->harga_paket ?>"
                                    data-deskripsi="<?= htmlspecialchars($p->deskripsi ?? '') ?>"
                                    data-butuh="<?= $p->butuh_kamar ?>">
                                    <?= htmlspecialchars($p->nama_paket) ?> 
                                    (Rp <?= number_format($p->harga_paket,0,',','.') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- KAMAR -->
                    <div class="form-group" id="kamar_box" style="display:none;">
                        <label>Kamar <span class="text-danger">*</span></label>
                        <select name="id_kamar" id="id_kamar" class="form-control">
                            <option value="">-- Pilih Kamar --</option>
                            <?php foreach($kamar as $k): ?>
                                <option value="<?= $k->id_kamar ?>"
                                    data-harga="<?= $k->harga_malam ?>"
                                    data-fasilitas="<?= htmlspecialchars($k->fasilitas ?? '') ?>">
                                    <?= htmlspecialchars($k->nomor_kamar) ?> - <?= htmlspecialchars($k->nama_tipe) ?>
                                    (Rp <?= number_format($k->harga_malam,0,',','.') ?>/malam)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- TANGGAL CHECK IN / OUT -->
                    <div class="row">
                        <div class="col-md-6">
                            <label>Check In <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_checkin" id="tgl_checkin" class="form-control" 
                                   value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label>Check Out <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_checkout" id="tgl_checkout" class="form-control" 
                                   value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                        </div>
                    </div>

                    <br>

                    <!-- METODE PEMBAYARAN -->
                    <div class="form-group">
                        <label>Metode Pembayaran <span class="text-danger">*</span></label>
                        <select name="id_metode" id="id_metode" class="form-control" required>
                            <option value="">-- Pilih Metode --</option>
                            <?php foreach($metode as $m): ?>
                                <option value="<?= $m->id_metode ?>">
                                    <?= htmlspecialchars($m->nama_metode) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- BUKTI PEMBAYARAN -->
                    <div class="form-group" id="bukti_container" style="display:none;">
                        <label>Bukti Pembayaran <span class="text-danger" id="wajib_bukti">*</span></label>
                        <input type="file" name="foto_bukti" id="foto_bukti" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, JPEG, PNG (maks 2MB)</small>
                    </div>

                </div>

                <!-- ======================= KANAN ======================= -->
                <div class="col-md-6">

                    <h5>Deskripsi Paket</h5>
                    <div id="fasilitas_paket" class="border p-3 mb-3 bg-light" style="min-height:100px; border-radius:8px;">
                        <small class="text-muted">Pilih paket terlebih dahulu</small>
                    </div>

                    <h5>Fasilitas Kamar</h5>
                    <div id="fasilitas_kamar" class="border p-3 mb-3 bg-light" style="min-height:100px; border-radius:8px;">
                        <small class="text-muted">Pilih kamar untuk melihat fasilitas</small>
                    </div>

                    <h5>Ringkasan Harga</h5>
                    <table class="table table-sm table-bordered bg-white">
                        <tr>
                            <th width="50%">Malam Menginap</th>
                            <td id="sum_malam_awal">0 malam</td>
                        </tr>
                        <tr>
                            <th>Harga Paket</th>
                            <td id="sum_harga_paket">Rp 0</td>
                        </tr>
                        <tr id="row_harga_kamar">
                            <th>Harga Kamar / Malam</th>
                            <td id="sum_harga_kamar">Rp 0</td>
                        </tr>
                        <tr class="table-info">
                            <th>Total Tagihan</th>
                            <td id="sum_total"><strong>Rp 0</strong></td>
                        </tr>
                    </table>

                </div>

            </div>

            <hr>

            <button type="submit" class="btn btn-success btn-lg px-5" id="btnSubmit">
                <i class="fa fa-save"></i> Simpan Reservasi
            </button>
            <a href="<?= site_url('reservasi') ?>" class="btn btn-secondary btn-lg px-5">
                <i class="fa fa-times"></i> Batal
            </a>

        </form>
    </div>
</div>

<script>
// Helper format rupiah
function rupiah(v) {
    return "Rp " + new Intl.NumberFormat('id-ID').format(v);
}

// Hitung total harga
function hitung() {
    let paketSel = document.getElementById("id_paket");
    let kamarSel = document.getElementById("id_kamar");
    let checkin  = document.getElementById("tgl_checkin").value;
    let checkout = document.getElementById("tgl_checkout").value;

    let hargaPaket = paketSel.value ? Number(paketSel.options[paketSel.selectedIndex].dataset.harga) : 0;
    let butuhKamar = paketSel.value ? Number(paketSel.options[paketSel.selectedIndex].dataset.butuh) : 0;
    let hargaKamar = 0;

    if (butuhKamar === 1 && kamarSel.value) {
        hargaKamar = Number(kamarSel.options[kamarSel.selectedIndex].dataset.harga);
    }

    let malam = 0;
    if (checkin && checkout) {
        let inDate = new Date(checkin);
        let outDate = new Date(checkout);
        malam = Math.max(0, Math.round((outDate - inDate) / 86400000));
    }

    let total = butuhKamar === 1 ? hargaPaket + (malam * hargaKamar) : hargaPaket;

    // Update tampilan
    document.getElementById("sum_malam_awal").innerText = malam + " malam";
    document.getElementById("sum_harga_paket").innerText = rupiah(hargaPaket);
    document.getElementById("sum_harga_kamar").innerText = rupiah(hargaKamar);
    document.getElementById("sum_total").innerHTML = "<strong>" + rupiah(total) + "</strong>";

    // Sembunyikan baris harga kamar jika paket tidak butuh kamar
    document.getElementById("row_harga_kamar").style.display = butuhKamar === 1 ? "table-row" : "none";
}

// Event: Pilih Paket
document.getElementById("id_paket").addEventListener("change", function() {
    let opt = this.options[this.selectedIndex];
    let deskripsi = opt.dataset.deskripsi || "";
    let butuh = Number(opt.dataset.butuh);

    // Deskripsi paket
    document.getElementById("fasilitas_paket").innerHTML = 
        deskripsi ? "<pre style='white-space: pre-wrap;'>" + deskripsi + "</pre>" 
                  : "<small class='text-muted'>Pilih paket terlebih dahulu</small>";

    // Tampil/sembunyi kamar
    if (butuh === 1) {
        document.getElementById("kamar_box").style.display = "block";
        document.getElementById("id_kamar").required = true;
    } else {
        document.getElementById("kamar_box").style.display = "none";
        document.getElementById("id_kamar").required = false;
        document.getElementById("id_kamar").value = "";
        document.getElementById("fasilitas_kamar").innerHTML = "<small class='text-muted'>Paket ini tidak membutuhkan kamar</small>";
    }

    hitung();
});

// Event: Pilih Kamar
document.getElementById("id_kamar").addEventListener("change", function() {
    let opt = this.options[this.selectedIndex];
    let fasilitas = opt.dataset.fasilitas || "";
    document.getElementById("fasilitas_kamar").innerHTML = 
        fasilitas ? fasilitas.replace(/\n/g, "<br>") 
                  : "<small class='text-muted'>Pilih kamar untuk melihat fasilitas</small>";
    hitung();
});

// Event: Tanggal berubah
["tgl_checkin", "tgl_checkout"].forEach(id => {
    document.getElementById(id).addEventListener("change", hitung);
});

// Event: Metode Pembayaran → tampilkan bukti
document.getElementById("id_metode").addEventListener("change", function() {
    let text = this.options[this.selectedIndex].text.toLowerCase();
    let container = document.getElementById("bukti_container");
    let wajib = document.getElementById("wajib_bukti");

    if (text.includes("tunai")) {
        container.style.display = "none";
        wajib.style.display = "none";
    } else {
        container.style.display = "block";
        wajib.style.display = "inline";
    }
});

// Validasi sebelum submit: jika non-tunai, wajib upload bukti
document.getElementById("formReservasi").addEventListener("submit", function(e) {
    let metodeText = document.getElementById("id_metode").options[
        document.getElementById("id_metode").selectedIndex
    ].text.toLowerCase();

    if (!metodeText.includes("tunai")) {
        let fileInput = document.getElementById("foto_bukti");
        if (!fileInput.files || fileInput.files.length === 0) {
            e.preventDefault();
            alert("Bukti pembayaran wajib diupload untuk metode pembayaran non-tunai!");
            fileInput.focus();
        }
    }
});

// Jalankan saat load (jika ada paket default, dll)
hitung();
</script>