<?php

session_start();


require '../koneksi.php'; // $DBH akan tersedia dari sini


$username = $_POST['username'];
$password = $_POST['password'];


try {

    // ---- Tahap 1: Cek ke tabel Admin ----
    $stmt = $DBH->prepare("SELECT * FROM Admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();


    if ($admin && $password == $admin['password']) {

    session_regenerate_id(); // Tindakan keamanan yang baik
    $_SESSION['user_id'] = $admin['id_Admin'];
    $_SESSION['username'] = $admin['username'];
    $_SESSION['role'] = 'admin';

    // 2. Arahkan (redirect) ke dashboard admin
    header("Location: ../admin/halaman_admin.php");
        exit; // Hentikan skrip
}

$stmt = $DBH->prepare("SELECT * FROM User WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && $password == $user['password']) {

        // ---- LOGIN BERHASIL (SEBAGAI SISWA) ----

        // 1. Set data session
    $_SESSION['user_id'] = $user['id_user'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = 'siswa';

        // 2. Arahkan ke dashboard siswa
    header("Location: ../halaman_utama.php");
        exit; // Hentikan skrip
    }

    die("Login Gagal. Username atau password salah.");
    
} catch (PDOException $e) {
    die("Error database saat proses login: " . $e->getMessage());
}

?>