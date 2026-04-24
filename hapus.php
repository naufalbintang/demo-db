<?php
require "db.php";

function isIdExist(){
    if(!isset($_GET["id"])){
        return;
    }

    if($_GET["tabel"] == "mahasiswa"){
        deleteFromMahasiswa();
    }

    if($_GET["tabel"] == "prodi"){
        deleteFromProdi();
    }
}

function deleteFromMahasiswa(){
    $query = "DELETE FROM mahasiswa WHERE id = $_GET[id]";
    execute($query);
    header("Location: index.php");
    exit();
}

function deleteFromProdi(){
    $query = "DELETE FROM prodi WHERE id = $_GET[id]";
    execute($query);
    header("Location: prodi.php");
    exit();
}

isIdExist();
