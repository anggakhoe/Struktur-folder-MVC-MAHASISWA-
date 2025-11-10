<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notifikasi</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #caf0f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .alert {
            padding: 25px 40px;
            border-radius: 15px;
            text-align: center;
            color: white;
            font-size: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            animation: fadeIn 0.4s ease;
        }
        .success { background: #2ecc71; }
        .error { background: #e74c3c; }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
    <meta http-equiv="refresh" content="2;url=index.php">
</head>
<body>
    <div class="alert <?= $status ?>">
        <?= htmlspecialchars($pesan) ?><br>
        <small>Anda akan diarahkan kembali...</small>
    </div>
</body>
</html>
