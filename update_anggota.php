<?php
    include "koneksi.php";

    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $status = $_POST['status_keanggotaan'];

    $file = $_FILES['profil']['name'];

    if ($file != "") {
        $tmp = $_FILES['profil']['tmp_name'];
        move_uploaded_file($tmp, "foto_profil/".$file);

        mysqli_query($koneksi, "UPDATE anggota SET
            nama='$nama',
            alamat='$alamat',
            email='$email',
            profil='$file',
            status_keanggotaan='$status'
        WHERE id_anggota='$id'");
    } else {
        mysqli_query($koneksi, "UPDATE anggota SET
            nama='$nama',
            alamat='$alamat',
            email='$email',
            status_keanggotaan='$status'
        WHERE id_anggota='$id'");
    }

    header("location:index.php");
?>