<?php

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0"); // Pastikan halaman kadaluwarsa di masa lalu

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit; // WAJIB: Hentikan skrip agar HTML di bawah tidak tampil
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Beranda</title>
</head>
<body>
	<b>INI HALAMAN ADMIN</b><br>
	<a href="form_pendaftaran.php">Pendaftaran</a><br>
	<a href="form_edit_profil.php">Edit Profil</a><br>
	<a href="../tetap/logout.php">logout</a>
</body>
</html>