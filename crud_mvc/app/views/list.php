<!DOCTYPE html>
<html>
<head>
  <title>Daftar User</title>
</head>
<body>
<h1>Data User</h1>
<?php if (!empty($data['users'])): ?>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nama</th><th>Email</th><th>Alamat</th></tr>
<?php foreach ($data['users'] as $user): ?>
<tr>
  <td><?= $user['id']; ?></td>
  <td><?= $user['name']; ?></td>
  <td><?= $user['email']; ?></td>
  <td><?= $user['address']; ?></td>
</tr>
<h2>Tambah User</h2>
<form method="POST" action="../app/controllers/User.php?action=add">
  <input type="text" name="name" placeholder="Nama" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="text" name="address" placeholder="Alamat" required>
  <button type="submit">Tambah</button>
</form>
<hr>
<?php endforeach; ?>
</table>
<?php else: ?>
<p>Belum ada data user.</p>
<?php endif; ?>
</body>
</html>
