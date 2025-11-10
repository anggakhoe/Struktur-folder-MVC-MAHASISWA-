<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #caf0f8; }
        .form-container {
            width: 400px;
            background: white;
            padding: 25px;
            margin: 60px auto;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; color: #0077b6; }
        input[type=text] {
            width: 100%; padding: 10px; margin: 10px 0;
            border: 1px solid #ccc; border-radius: 8px;
        }
        button {
            width: 100%; padding: 10px; border: none; border-radius: 8px;
            background: #00b4d8; color: white; font-weight: bold;
        }
        a { display: block; text-align: center; margin-top: 10px; color: #0077b6; text-decoration: none; }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Edit Mahasiswa</h2>
    <form method="post" action="?action=update&id=<?= $mhs['id'] ?>">
        <input type="text" name="nim" value="<?= htmlspecialchars($mhs['nim']) ?>" required>
        <input type="text" name="nama" value="<?= htmlspecialchars($mhs['nama']) ?>" required>
        <input type="text" name="jurusan" value="<?= htmlspecialchars($mhs['jurusan']) ?>" required>
        <button type="submit">Update</button>
    </form>
    <a href="index.php">← Kembali</a>
</div>
</body>
</html>
