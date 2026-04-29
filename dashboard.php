<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Demo Security Lab</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .alert {
            background: #d4edda;
            border-left: 4px solid #28a745;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .badge {
            background: #007bff;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }
        .info-card {
            background: #e7f3ff;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏢 Dashboard Sistem</h1>
        <div class="alert">
            ✅ <strong>Login Berhasil!</strong> Anda masuk sebagai <strong><?php echo htmlspecialchars($user['fullname']); ?></strong>
            <span class="badge"><?php echo htmlspecialchars($user['role']); ?></span>
        </div>
        
        <div class="info-card">
            <h3>📊 Informasi Akun Anda:</h3>
            <table style="width:100%; border-collapse: collapse;">
                <tr><td style="padding:8px 0;"><strong>Username:</strong></td><td><?php echo htmlspecialchars($user['username']); ?></td></tr>
                <tr><td style="padding:8px 0;"><strong>Role:</strong></td><td><?php echo htmlspecialchars($user['role']); ?></td></tr>
                <tr><td style="padding:8px 0;"><strong>ID User:</strong></td><td><?php echo $user['id']; ?></td></tr>
            </table>
        </div>
        
        <div style="margin-top: 30px;">
            <h3>⚠️ Apa yang baru saja terjadi?</h3>
            <p>Jika Anda bisa masuk tanpa password yang benar (misalnya dengan <code>admin' --</code>), itu artinya website ini <strong>rentan terhadap SQL Injection</strong>!</p>
            <p>Peretas bisa mengeksploitasi celah ini untuk:</p>
            <ul>
                <li>Mengakses semua data pengguna</li>
                <li>Menghapus atau mengubah database</li>
                <li>Mengambil alih akun admin</li>
            </ul>
        </div>
        
        <div style="margin-top: 30px;">
            <a href="logout.php"><button>🚪 Logout</button></a>
            <a href="index.php" style="margin-left: 10px;"><button style="background:#6c757d;">⬅️ Kembali ke Login</button></a>
        </div>
    </div>
</body>
</html>