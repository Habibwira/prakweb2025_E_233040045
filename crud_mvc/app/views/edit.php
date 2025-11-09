<!DOCTYPE html>
<html>
<head>
    <title>Edit Data User</title>
</head>
<body>
<h1>Edit Data User</h1>

<form method="POST" action="../app/controllers/User.php?action=update">
    <input type="hidden" name="id" value="<?= $data['user']['id']; ?>">
    <label>Nama:</label><br>
    <input type="text" name="name" value="<?= $data['user']['name']; ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $data['user']['email']; ?>" required><br><br>

    <label>Alamat:</label><br>
    <input type="text" name="address" value="<?= $data['user']['address']; ?>" required><br><br>

    <button type="submit">Simpan Perubahan</button>
</form>

<a href="../../public/index.php">Kembali ke Daftar</a>
</body>
</html>
