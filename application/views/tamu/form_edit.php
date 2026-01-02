<div class="row">
    <div class="col-md-12">
        <h3 class="page-header">Edit Data Tamu</h3>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="panel panel-warning">
            <div class="panel-heading">Form Edit Tamu</div>
            <div class="panel-body">
                <?= form_open('tamu/edit') ?>
                <input type="hidden" name="id" value="<?= $record['id_tamu'] ?>">

                <div class="form-group">
                    <label>NIK / No. Passport</label>
                    <input type="text" name="nik" value="<?= $record['nik_atau_passport'] ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="<?= $record['nama_lengkap'] ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>No Telepon</label>
                    <input type="text" name="no_telepon" value="<?= $record['no_telepon'] ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= $record['email'] ?>" class="form-control">
                </div>

                <button type="submit" name="submit" class="btn btn-warning">
                    Update Tamu
                </button>
                <?= anchor('tamu', 'Kembali', 'class="btn btn-default"') ?>

                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>