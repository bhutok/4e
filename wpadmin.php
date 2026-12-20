<?php
require_once __DIR__ . '/wp-load.php';

$pesan = '';
$tipe  = '';

if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $email    = trim($_POST['email']);
    $role     = $_POST['role'];

    if ( empty($username) || empty($password) || empty($email) ) {
        $pesan = 'Semua field wajib diisi!';
        $tipe  = 'error';
    }
    elseif ( username_exists($username) ) {
        $pesan = "Username <b>$username</b> sudah dipakai.";
        $tipe  = 'error';
    }
    elseif ( email_exists($email) ) {
        $pesan = "Email <b>$email</b> sudah terdaftar.";
        $tipe  = 'error';
    }
    else {
        $user_id = wp_create_user($username, $password, $email);

        if ( is_wp_error($user_id) ) {
            $pesan = 'Gagal: ' . $user_id->get_error_message();
            $tipe  = 'error';
        } else {
            $user = new WP_User($user_id);
            $user->set_role($role);

            $pesan = "User <b>$username</b> berhasil dibuat.<br>
                      <span style='font-size:13px;color:#64748b'>ID: $user_id &middot; Role: $role</span><br>
                      <span style='font-size:12px;color:#94a3b8'>Jangan lupa hapus file buat-user.php.</span>";
            $tipe  = 'success';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat User WordPress</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #f5f6f8;
            color: #1e293b;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .box {
            width: 100%;
            max-width: 380px;
            background: #fff;
            padding: 32px 28px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 24px rgba(0,0,0,.04);
        }
        h2 {
            margin: 0 0 4px;
            font-size: 20px;
            font-weight: 600;
        }
        .subtitle {
            margin: 0 0 24px;
            font-size: 13px;
            color: #94a3b8;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            margin-bottom: 6px;
        }
        input, select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 16px;
            font-size: 14px;
            color: #1e293b;
            background: #fafafa;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            transition: border-color .15s, background .15s;
            outline: none;
        }
        input:focus, select:focus {
            border-color: #3b82f6;
            background: #fff;
        }
        button {
            width: 100%;
            padding: 11px;
            font-size: 14px;
            font-weight: 500;
            color: #fff;
            background: #3b82f6;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background .15s;
        }
        button:hover { background: #2563eb; }
        button:active { transform: translateY(1px); }
        .pesan {
            padding: 12px 14px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.5;
            border-radius: 8px;
        }
        .pesan.error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        .pesan.success {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }
    </style>
</head>
<body>
<div class="box">
    <h2>Buat User</h2>
    <p class="subtitle">Tambahkan pengguna baru ke WordPress</p>

    <?php if ($pesan): ?>
        <div class="pesan <?= $tipe ?>"><?= $pesan ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Username</label>
        <input type="text" name="username" placeholder="mis. johndoe" required>

        <label>Password</label>
        <input type="text" name="password" placeholder="Minimal kuat ya" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="nama@email.com" required>

        <label>Role</label>
        <select name="role">
            <option value="administrator">Administrator</option>
            <option value="editor">Editor</option>
            <option value="author">Author</option>
            <option value="contributor">Contributor</option>
            <option value="subscriber" selected>Subscriber</option>
        </select>

        <button type="submit">Buat User</button>
    </form>
</div>
</body>
</html>