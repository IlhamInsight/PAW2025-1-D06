<?php 
	require_once 'koneksi.php';
	$admins = [];
	$users = [];
	$error_massage = null;

	try {
		$stmnt = $DBH->prepare("(SELECT username, password, 'admin' AS source_table FROM Admin)UNION ALL(SELECT username,password, 'user' AS source_table FROM User)");
		$stmnt->execute();
		$all_data = $stmnt->fetchAll();

		foreach($all_data as $login) {
			if ($login['source_table']=='admin') {
				$admins[] = $login;
			} else {
				$users[] = $login;
			}
		}

	} catch (PDOException $e) {
		$error_massage = "Gagal mengambil pesan" . $e->getMessage();
	}

 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<b>INI ADALAH HALAMAN LOGIN</b>
	<form action="proses/login_proses.php" method="POST">
		<label for="username">Username</label>
		<input type="text" name="username"><br>
		<label for="password">password</label>
		<input type="text" name="password"><br>
		<input type="submit" value="LOGIN" >
		<p>Belum Punya Akun?<a href="form_register.php">Daftar Disini</a></p>
	</form>
</body>
</html>

<hr>
    <h3>Data Login di Database (Alat Debug)</h3>

    <?php if ($error_massage): ?>
        <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error_massage); ?></p>
    <?php else: ?>
    
        <h4>Tabel: Admin</h4>
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Password (Teks Biasa)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($admins) > 0): ?>
                    <?php foreach ($admins as $admin): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($admin['username']); ?></td>
                            <td><?php echo htmlspecialchars($admin['password']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2">Tabel Admin kosong.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <br>
        <h4>Tabel: User</h4>
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Password (Teks Biasa)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($users) > 0): ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['password']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2">Tabel User kosong.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
    <?php endif; ?>
    <hr>