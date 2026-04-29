<?php

session_start();
require_once 'config.php';

$error_msg = '';
$debug_sql = '';
$last_input = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $last_input = ['username' => $username, 'password' => $password];
    
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $debug_sql = $query; 
    
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user'] = $user;
        $_SESSION['logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error_msg = "❌ Login Gagal! Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo SQL Injection Lab | Website Rentan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
        }
        .warning-header {
            background: #dc3545;
            color: white;
            padding: 15px;
            text-align: center;
            font-weight: bold;
        }
        .card {
            padding: 30px;
        }
        h2 {
            color: #333;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
        }
        input {
            width: 100%;
            padding: 12px 15px;
            margin: 8px 0 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #dc3545;
            box-shadow: 0 0 5px rgba(220,53,69,0.3);
        }
        label {
            font-weight: 600;
            color: #555;
            display: block;
        }
        button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
        }
        button:hover {
            background: #c82333;
            transform: translateY(-1px);
        }
        .error-box {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
            color: #721c24;
            font-size: 14px;
        }
        .sql-debug {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            margin-top: 20px;
            overflow-x: auto;
        }
        .sql-debug h4 {
            color: #ff79c6;
            margin-bottom: 10px;
        }
        .sql-debug code {
            white-space: pre-wrap;
            word-break: break-all;
        }
        .injection-tips {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 13px;
            border-left: 4px solid #ffc107;
        }
        .injection-tips h4 {
            color: #856404;
            margin-bottom: 8px;
        }
        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #eee;
        }
        footer {
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="warning-header">
            ⚠️ LAB DEMO SQL INJECTION - SENGJAJA DIBUAT RENTAN ⚠️
        </div>
        <div class="card">
            <h2>🔐 Sistem Login Demo</h2>
            <p class="subtitle">Website ini <strong>sengaja rentan</strong> terhadap SQL Injection untuk demonstrasi edukasi</p>
            
            <?php if($error_msg): ?>
                <div class="error-box">
                    <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <label>👤 Username</label>
                <input type="text" name="username" placeholder="Masukkan username" 
                       value="<?php echo isset($last_input['username']) ? htmlspecialchars($last_input['username']) : ''; ?>" 
                       autocomplete="off">
                
                <label>🔒 Password</label>
                <input type="password" name="password" placeholder="Masukkan password">
                
                <button type="submit">🚪 Login</button>
            </form>
            <hr>
            <div style="font-size: 13px; color: #666;">
                <strong>📋 Akun Demo (Login Normal):</strong><br>
                • admin / admin123 (Super Admin)<br>
                • staff / staff456 (Staff)<br>
                • customer / cust789 (Customer)
            </div>
        </div>
        <footer>
            🧪 HANYA UNTUK LABORATORIUM LOKAL | JANGAN DIGUNAKAN DI PRODUKSI
        </footer>
    </div>
</body>
</html>