<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hotel Reservasi</title>
    <link href="<?= base_url('assets/login_style.css') ?>" rel="stylesheet" type="text/css"/>
    <style>
        .user { display: none !important; } /* HILANGIN FOTO USER */
    </style>
</head>
<body>
    <div class="main">
        <!-- FOTO USER DIHAPUS -->
        <div class="login">
            <div class="inset">

                <!-- PESAN ERROR / SUKSES -->
                <?php if($this->session->flashdata('error')): ?>
                    <div style="color:#fff;background:#e74c3c;padding:10px;border-radius:5px;margin-bottom:15px;text-align:center;">
                        <?= $this->session->flashdata('error') ?>
                    </div>
                <?php endif; ?>

                <?php if($this->session->flashdata('sukses')): ?>
                    <div style="color:#fff;background:#27ae60;padding:10px;border-radius:5px;margin-bottom:15px;text-align:center;">
                        <?= $this->session->flashdata('sukses') ?>
                    </div>
                <?php endif; ?>

                <?= form_open('auth/login'); ?>
                    <div>
                        <span><label>LOGIN HOTEL RESERVASI</label></span>
                        <div>
                            <span><label>Username</label></span>
                            <span><input type="text" name="username" class="textbox" required autofocus></span>
                        </div>
                        <div>
                            <span><label>Password</label></span>
                            <span><input type="password" name="password" class="password" required></span>
                        </div>
                        <div class="sign">
                            <div class="submit">
                                <input type="submit" name="submit" value="LOGIN">
                            </div>
                            <span class="forget-pass">
                                <a href="<?= site_url('auth/form_reset') ?>">Lupa Password?</a><br>
                                <a href="<?= site_url('auth/form_regis') ?>">Registrasi Akun Baru</a>
                            </span>
                            <div class="clear"></div>
                        </div>
                    </div>
                <?= form_close(); ?>
            </div>
        </div>
    </div>
</body>
</html>