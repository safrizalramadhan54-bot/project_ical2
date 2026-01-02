<div class="row">
    <div class="col-md-12">
        <h3 class="page-header">Tambah Tamu Baru</h3>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="panel panel-primary">
            <div class="panel-heading">Form Tambah Tamu</div>
            <div class="panel-body">
                <?= form_open('tamu/post') ?>

                <div class="form-group">
                    <label>NIK / No. Passport</label>
                    <input type="text" name="nik" class="form-control" placeholder="contoh: 3171234567890001" required>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Ahmad Fauzi" required>
                </div>

                <div class="form-group">
                    <label>No Telepon</label>
                    <input type="text" name="no_telepon" class="form-control" placeholder="081234567890" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="email@contoh.com">
                </div>

                <button type="submit" name="submit" class="btn btn-success">
                    Simpan Tamu
                </button>
                <?= anchor('tamu', 'Kembali', 'class="btn btn-default"') ?>

                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>