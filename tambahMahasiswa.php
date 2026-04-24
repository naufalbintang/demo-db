<?php
    require "db.php";
    
    // mengambil data prodi untuk drop down
    $query = "SELECT id as id_prodi, nama as nama_prodi FROM prodi";
    $dataProdi = query($query);

    // memasukkan data ke tabel
    if(isset($_POST["nama"]) && isset($_POST["prodi"])){
        $nama = $_POST["nama"];
        $prodi = $_POST["prodi"];
        $query = "INSERT INTO mahasiswa (nama, prodi_id) VALUES ('$nama', '$prodi')";
        execute($query);
    }
    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah</title>
</head>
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
    <form action="" method="post" style="display: flex; flex-direction: column; gap: 10px; justify-content: center; align-items: center; height: 100vh;">
        <div>
            <label for="">Nama</label>
            <input type="text" name="nama" id="nama">
        </div>
        <div>
            <label for="">Prodi</label>
            <select name="prodi" id="prodi">
                <?php foreach($dataProdi as $data):?>
                    <option value="<?= $data["id_prodi"] ?>"><?= $data["nama_prodi"] ?></option>
                <?php endforeach;?>
            </select>
        </div>
        <div>
            <button type="submit">Submit</button>
        </div>
    </form>
</body>
</html>