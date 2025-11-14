<?php
require_once '../koneksi.php';

// 2. Ambil data mentah dari form
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password']; // Password mentah dari user

try {
    // Siapkan kueri
    $stmt = $DBH->prepare("INSERT INTO User (username, email, password) VALUES (?, ?, ?)");
    
    // Jalankan kueri dengan data dari form
    $stmt->execute([
        $username,
        $email,
        $password // Simpan password yang sudah di-hash
    ]);
    echo "Registrasi Berhasil! Mengalihkan ke halaman login...";
    header("Location: ../index.php?status=sukses");
    exit;

} catch (PDOException $e) {
    die("Error: Gagal mendaftarkan akun. " . $e->getMessage());
}

?>