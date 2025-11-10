<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #a0c4ff, #caf0f8);
            margin: 0;
            padding: 0;
        }
        .container {
            width: 85%;
            margin: 50px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #0077b6;
        }
        .btn {
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-tambah {
            background: #00b4d8;
            color: white;
        }
        .btn-edit {
            background: #ffd60a;
            color: #000;
        }
        .btn-hapus {
            background: #ef233c;
            color: white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
        }
        th {
            background: #0077b6;
            color: white;
        }
        tr:hover {
            background: #caf0f8;
        }
        .aksi a {
            margin: 0 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>📋 Daftar Mahasiswa</h2>
    <a href="?action=tambah" class="btn btn-tambah">+ Tambah Mahasiswa</a><br><br>

    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
        <?php if (!empty($dataMahasiswa)): $no=1; foreach ($dataMahasiswa as $mhs): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($mhs['nim']) ?></td>
                <td><?= htmlspecialchars($mhs['nama']) ?></td>
                <td><?= htmlspecialchars($mhs['jurusan']) ?></td>
                <td class="aksi">
                    <a href="?action=edit&id=<?= $mhs['id'] ?>" class="btn btn-edit">Edit</a>
                    <a href="?action=hapus&id=<?= $mhs['id'] ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; else: ?>
            <tr><td colspan="5">Belum ada data mahasiswa.</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
