<?php
    // $host = "localhost";
    // $username = "root";
    // $password = "";
    // $dbName = "demo_db";

    // // set data source name
    // $dsn = "mysql:host={$host};dbname={$dbName}";

    // // membuat instane pdo
    // $conn = new PDO($dsn, $username, $password);

    // // pdo query
    // $stmt = $conn->query("SELECT * FROM prodi");

    // $datas = $stmt->fetchALL(PDO::FETCH_ASSOC);

    require 'db.php';
    $query = "SELECT * FROM prodi";
    $datas = query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurusan</title>
</head>
<style>
    th, td{
        padding: 15px;
    }
</style>
<body>
    <header>
        <nav style="display: flex; justify-content: space-between;">
            <div>
                <a href="index.php">Mahasiswa</a>
                <a href="prodi.php">Prodi</a>
            </div>
            <div>
                <a href="tambah.php?tabel=mahasiswa">Tambah Data</a>
            </div>
        </nav>
    </header>
    <main style="display: flex; width: 100%; height: 100vh; justify-content: center; align-items: center;">
        <table border="1">
            <tr>
                <th>No</th>
                <th>Prodi</th>
                <th>Aksi</th>
            </tr>
            <?php $counter = 1?>
            <?php foreach($datas as $data): ?>
                <tr>
                    <td><?=  $counter ?></td>
                    <td><?= $data["nama"] ?></td>
                    <td>
                        <a href="">Edit</a>
                        <a href="hapus.php?id=<?= $data["id"] ?>&tabel=prodi">Hapus</a>
                </tr>
            <?php $counter++?>
            <?php endforeach; ?>
        </table>
    </main>
</body>
</html>