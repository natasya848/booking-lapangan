<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= esc($webDetail['title'] ?? 'Login'); ?></title>
    <link rel="icon" type="image/png"
        href="<?= base_url('images/default-logo.png'); ?>">

    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">

    <style>
    body {
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        font-family: 'Jost', sans-serif;
        background: linear-gradient(135deg, #0f5132, #198754, #20c997);
    }

    .main {
        width: 400px;
        height: 480px;
        background: #ffffff;
        overflow: hidden;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
        position: relative;
    }

    .title-btn {
        color: #198754;
        font-size: 2em;
        display: flex;
        justify-content: center;
        margin: 25px 0 10px;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer;
    }

    input {
        width: 75%;
        background: #f1fdf7;
        display: block;
        margin: 15px auto;
        padding: 12px;
        border: 1px solid #c8e6d5;
        outline: none;
        border-radius: 8px;
        transition: 0.2s;
    }

    input:focus {
        border-color: #20c997;
        box-shadow: 0 0 0 2px rgba(32, 201, 151, 0.2);
    }

    button {
        width: 75%;
        height: 45px;
        margin: 20px auto;
        display: block;
        color: #fff;
        background: linear-gradient(135deg, #198754, #157347);
        font-size: 1em;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.2s;
    }

    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.2);
    }

    .form-extras {
        width: 80%;
        margin: 0 auto;
        font-size: 0.85em;
        display: flex;
        justify-content: space-between;
    }

    .form-extras a {
        color: #198754;
        text-decoration: none;
        font-weight: 500;
    }

    .form-extras a:hover {
        text-decoration: underline;
    }

    .error {
        background: #ffe5e5;
        color: #b02a37;
        padding: 8px;
        width: 80%;
        margin: 0 auto 10px;
        border-radius: 6px;
        font-size: .85em;
        text-align: center;
    }

    /* ===== HEADER SWITCH (LOGIN | REGISTER) ===== */
    .switch-box {
        text-align: center;
        margin-top: 15px;
        font-size: 0.9em;
    }

    .switch-box a {
        color: #198754;
        font-weight: bold;
        text-decoration: none;
    }

    .switch-box a:hover {
        text-decoration: underline;
    }

    .login {
        background: #ffffff;
        padding-top: 5px;
    }

    .g-recaptcha {
        display: flex;
        justify-content: center;
        margin-top: 10px;
    }
</style>

</head>

<body>

    <div class="main">

        <div class="login">
            <form action="<?= base_url('/login') ?>" method="post">
                <?= csrf_field() ?>

                <span class="title-btn">Login</span>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="error">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <input type="text" name="user" placeholder="Username"
                    value="<?= old('user') ?>" required>

                <input type="password" name="pass" placeholder="Password" required>

                <div class="form-extras">
                    <a href="<?= base_url('/forgotpass') ?>">Forgot password?</a>
                </div>

                <!-- CAPTCHA -->
                <div class="g-recaptcha" data-sitekey="6LeZQekqAAAAAPiNKQ3qaP5Rr-UrphqwjW894Am2"></div>

                <div id="math-captcha" style="display:none;">
                    <label class="form-extras">
                        Berapakah hasil dari <?= esc($soal_captcha ?? '') ?>?
                    </label>
                    <input type="text" name="captcha_jawaban">
                </div>

                <input type="hidden" name="is_online" id="is_online" value="1">

                <button type="submit">Login</button>
                <div class="switch-box">
                    Belum punya akun? <a href="<?= base_url('/register') ?>">Daftar di sini</a>
                </div>
            </form>
        </div>

    </div>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        window.addEventListener('load', () => {
            const online = navigator.onLine;
            document.getElementById('is_online').value = online ? '1' : '0';

            document.querySelector('.g-recaptcha').style.display = online ? 'flex' : 'none';
            document.getElementById('math-captcha').style.display = online ? 'none' : 'block';
        });
    </script>

</body>
</html>
