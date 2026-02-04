<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>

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
            width: 380px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
            padding-bottom: 25px;
        }

        .title {
            text-align: center;
            font-size: 2em;
            color: #198754;
            font-weight: bold;
            margin: 25px 0 10px;
        }

        input, select {
            width: 80%;
            background: #f1fdf7;
            display: block;
            margin: 12px auto;
            padding: 12px;
            border: 1px solid #c8e6d5;
            border-radius: 8px;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #20c997;
            box-shadow: 0 0 0 2px rgba(32,201,151,0.2);
        }

        button {
            width: 80%;
            height: 45px;
            margin: 20px auto 10px;
            display: block;
            color: #fff;
            background: linear-gradient(135deg, #198754, #157347);
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.2);
        }

        .error {
            background: #ffe5e5;
            color: #b02a37;
            padding: 8px;
            width: 85%;
            margin: 10px auto;
            border-radius: 6px;
            font-size: .85em;
            text-align: center;
        }

        .switch-box {
            text-align: center;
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
    </style>
</head>
<body>

<div class="main">
    <div class="title">Register</div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="error"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('/register/save') ?>" method="post">
        <?= csrf_field() ?>

        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirm" placeholder="Konfirmasi Password" required>

        <select name="level" required>
            <option value="">-- Daftar sebagai --</option>
            <option value="3">Customer</option>
        </select>

        <button type="submit">Daftar Sekarang</button>
    </form>

    <div class="switch-box">
        Sudah punya akun? <a href="<?= base_url('login') ?>">Login di sini</a>
    </div>
</div>

</body>
</html>
