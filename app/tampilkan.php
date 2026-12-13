<?php
$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: '5432';
$dbname = getenv('DB_NAME') ?: 'app_db';
$user = getenv('DB_USER') ?: 'app_user';

$secretPath = '/run/secrets/db_password';
$password = getenv('DB_PASSWORD');
if ($password === false || $password === '') {
    $password = file_exists($secretPath) ? trim(file_get_contents($secretPath)) : '';
}

$sslmode = getenv('DB_SSLMODE') ?: '';
$connStr = "host=$host port=$port dbname=$dbname user=$user password=$password";
if ($sslmode !== '') {
    $connStr .= " sslmode=$sslmode";
}

$conn = pg_connect($connStr);
if (!$conn) {
    die("❌ Gagal terhubung ke database. Silakan cek koneksi jaringan.");
}

$result = pg_query($conn, "SELECT * FROM catatan ORDER BY dibuat_pada DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data dari Database</title>
    <style>
        body {
            font-family: Arial;
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        h1 {
            color: #2563eb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        th,
        td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f3f4f6;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f9fafb;
        }
        .status {
            background: #dcfce7;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            display: inline-block;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <h1>ðŸ“ Data Catatan-Ayulia Salsabila Rifdah</h1>
    <p class="status">âœ… Terhubung ke Database PostgreSQL</p>
    <?php if (pg_num_rows($result) > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Isi</th>
                <th>Dibuat Pada</th>
            </tr>
            <?php while ($row = pg_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['judul']) ?></td>
                    <td><?= htmlspecialchars($row['isi']) ?></td>
                    <td><?= htmlspecialchars($row['dibuat_pada']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Belum ada data. Silakan tambahkan data dulu.</p>
    <?php endif; ?>
    <p style="margin-top: 2rem;"><a href="index.html">â† Kembali ke Halaman Utama</a></p>
</body>
</html>
<?php
pg_close($conn);
?>
