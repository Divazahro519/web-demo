<?php

$host = 'localhost';
$user = 'root';      
$pass = '';          

$conn = new mysqli($host, $user, $pass);

$conn->query("CREATE DATABASE IF NOT EXISTS demo_security_lab");

$conn->select_db("demo_security_lab");

$conn->query("
    CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL,
        password VARCHAR(255) NOT NULL,
        fullname VARCHAR(100),
        role VARCHAR(20) DEFAULT 'user'
    )
");

$check = $conn->query("SELECT COUNT(*) as total FROM users");
$row = $check->fetch_assoc();
if ($row['total'] == 0) {
    $conn->query("INSERT INTO users (username, password, fullname, role) VALUES 
        ('admin', 'admin123', 'Administrator', 'super_admin'),
        ('staff', 'staff456', 'Staff Keuangan', 'staff'),
        ('customer', 'cust789', 'Pelanggan Demo', 'user')
    ");
    echo "Database dan tabel berhasil dibuat! <a href='index.php'>Kembali ke Login</a>";
    exit;
}

?>