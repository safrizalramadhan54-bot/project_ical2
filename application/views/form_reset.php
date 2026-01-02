<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link href="<?= base_url('assets/login_style.css') ?>" rel="stylesheet" type="text/css"/>
    <style>.user{display:none !important;}</style>
</head>
<body>
    <div class="main">
        <div class="login">
            <div class="inset">
                <?= form_open('auth/reset_password'); ?>

                <?php if($this->session->flashdata('error')): ?>
                    <div style="color:#fff;background:#e74c3c;padding:10px;border-radius:5px;margin:15px 0;text-align:center;">
                        <?= $this->session->flashdata('error') ?>
                    </div>
                <?php endif; ?>

                <div>
                    <span><label>RESET PASSWORD</label></span>
                    <span><label>Username</label></span>
                    <span><input type="text" name="username" class="textbox" required></span>
                </div>
                <div>
                    <span><label>Password Lama</label></span>
                    <span><input type="password" name="password_lama" class="password" required></span>
                </div>
                <div>
                    <span><label>Password Baru</label></span>
                    <span><input type="password" name="password_baru" class="password" required></span>
                </div>
                <div class="sign">
                    <div class="submit">
                        <input type="submit" name="submit" value="UBAH PASSWORD">
                    </div>
                    <span class="forget-pass">
                        <a href="<?= site_url('auth/login') ?>">Kembali ke Login</a>
                    </span>
                    <div class="clear"></div>
                </div>
                <?= form_close(); ?>
            </div>
        </div>
    </div>
</body>
</html>