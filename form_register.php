<?php
require_once 'koneksi.php'; // $DBH akan tersedia dari sini

$users = []; // Siapkan array kosong
$error_message = null; // Siapkan variabel untuk menampung pesan error


try {
    $stmt = $DBH->prepare("SELECT * FROM User");
    $stmt->execute();
    $users = $stmt->fetchAll(); // Ambil semua baris data

} catch (PDOException $e) {
    $error_message = "Gagal mengambil data: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Akun</title>
    </head>
<body>

    <form action="proses/register_proses.php" method="POST">
        <b>INI ADALAH HALAMAN REGISTER</b><br>
        <label for="username">Username</label>
        <input type="text" name="username"><br>
        <label for="email">Email</label>
        <input type="text" name="email"><br>
        <label for="password">password</label>
        <input type="text" name="password"><br>
        <label for="repassword">Re-Password</label>
        <input type="text" name="repassword"><br>
        <input type="submit" value="SUBMIT">
    </form>

    <hr>
    <h3>Data User di Database Saat Ini (Alat Debug)</h3>

    <?php if ($error_message): ?>
        <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error_message); ?></p>
        <p style="color: red; font-weight: bold;">Pastikan Anda sudah mengimpor file `ppdb.sql` ke database Anda.</p>

    <?php else: ?>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Password</th>
                </tr>
            </thead>
            <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['id_user']); ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['password']); ?></td>
                        </tr>
                    <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <hr>

</body>
</html>