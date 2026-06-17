<?php
// database.php

$host     = 'localhost';
$username = 'root';
$password = ''; // Isi jika MySQL Anda memiliki password
$dbname   = 'DB_SIMULASI_PBO_TI1C_ShafaSabilillah';

try {
    // 1. Inisialisasi koneksi PDO dengan konfigurasi DSN
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $db  = new PDO($dsn, $username, $password);
    
    // 2. Mengatur error mode ke Exception agar mempermudah pelacakan error
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 3. Mengatur default fetch mode menjadi Object sesuai prinsip PBO
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

} catch (PDOException $e) {
    // Menghentikan skrip dan menampilkan pesan jika koneksi gagal
    die("Koneksi database gagal: " . $e->getMessage());
}