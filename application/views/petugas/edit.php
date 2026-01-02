<h3>Edit Petugas Housekeeping</h3>
<form method="post">
    <div class="form-group">
        <label>Nama Petugas</label>
        <input type="text" name="nama" class="form-control" value="<?= $row['nama'] ?>" required>
    </div>
    <div class="form-group">
        <label>Shift</label>
        <select name="shift" class="form-control" required>
            <option value="pagi" <?= $row['shift']=='pagi'?'selected':''; ?>>Pagi</option>
            <option value="siang" <?= $row['shift']=='siang'?'selected':''; ?>>Siang</option>
            <option value="malam" <?= $row['shift']=='malam'?'selected':''; ?>>Malam</option>
        </select>
    </div>
    <button type="submit" name="submit" value="1" class="btn btn-primary">Update</button>
    <a href="<?= site_url('petugas') ?>" class="btn btn-default">Kembali</a>
</form>
