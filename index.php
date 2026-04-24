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
    // $data = $conn->query("SELECT mahasiswa.nama_mahasiswa, prodi.nama_prodi FROM mahasiswa JOIN prodi ON mahasiswa.prodi_id = prodi.id");

    // $datas = $data->fetchALL(PDO::FETCH_ASSOC);

    require 'db.php';
    $query = "SELECT mahasiswa.id as id_mahasiswa, mahasiswa.nama as nama_mahasiswa, prodi.nama as nama_prodi FROM mahasiswa JOIN prodi ON mahasiswa.prodi_id = prodi.id";
    $datas = query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahasiswa</title>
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
                <a href="tambahMahasiswa.php">Tambah Data</a>
            </div>
        </nav>
    </header>
    <main style="display: flex; width: 100%; height: 100vh; justify-content: center; align-items: center;">
        <table border="1">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Aksi</th>
            </tr>
            <?php $counter = 1 ?>
            <?php foreach($datas as $data): ?>
                <tr>
                    <td><?= $counter ?></td>
                    <td><?= $data["nama_mahasiswa"] ?></td>
                    <td><?= $data["nama_prodi"] ?></td>
                    <td>
                        <a href="">Edit</a>
                        <a href="hapus.php?id=<?= $data["id_mahasiswa"] ?>&tabel=mahasiswa">Hapus</a>
                    </td>
                </tr>
            <?php $counter++; ?>
            <?php endforeach; ?>
        </table>
    </main>
</body>
</html>