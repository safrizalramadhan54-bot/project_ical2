<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Hotel Reservasi</title>
    <link href="<?= base_url('assets/login_style.css') ?>" rel="stylesheet" type="text/css"/>
    <style>.user{display:none !important;}</style>
</head>
<body>
    <div class="main">
        <div class="login">
            <div class="inset">
                <?= form_open('auth/regis'); ?>

                <?php if($this->session->flashdata('sukses')): ?>
                    <div style="color:#fff;background:#27ae60;padding:10px;border-radius:5px;margin:15px 0;text-align:center;">
                        <?= $this->session->flashdata('sukses') ?>
                    </div>
                <?php endif; ?>

                <div>
                    <span><label>FORM REGISTRASI</label></span>
                    <span><label>Nama Lengkap</label></span>
                    <span><input type="text" name="nama_lengkap" class="textbox" required></span>
                </div>
                <div>
                    <span><label>Username</label></span>
                    <span><input type="text" name="username" class="textbox" required></span>
                </div>
                <div>
                    <span><label>Password</label></span>
                    <span><input type="password" name="password" class="textbox" required></span>
                </div>
                <div class="sign">
                    <div class="submit">
                        <input type="submit" name="submit" value="DAFTAR">
                    </div>
                    <span class="forget-pass">
                        <a href="<?= site_url('auth/login') ?>">Sudah punya akun? Login</a>
                    </span>
                    <div class="clear"></div>
                </div>
                <?= form_close(); ?>
            </div>
        </div>
    </div>
</body>
</html>