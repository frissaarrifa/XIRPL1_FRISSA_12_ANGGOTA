<?php
    include "koneksi.php";

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $status = $_POST['status_keanggotaan'];

    $profil = $_FILES['profil']['name'];

    if ($profil != "") {
        $tmp = $_FILES['profil']['tmp_name'];
        move_uploaded_file($tmp, "foto_profil/".$profil);
    }

    mysqli_query($koneksi, "INSERT INTO anggota VALUES (
        '',
        '$nama',
        '$alamat',
        '$email',
        '$profil',
        '$status'
    )");

    header("location:index.php");
?>