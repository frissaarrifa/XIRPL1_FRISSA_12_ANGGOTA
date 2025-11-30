<?php
    include "koneksi.php";

    $id = $_GET['id'];

    mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota='$id'");

    echo "<script>alert('Data akan di Hapus?'); window.location.href='index.php'</script>";

?>