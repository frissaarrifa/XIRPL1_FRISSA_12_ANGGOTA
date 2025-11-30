<?php 
    include "koneksi.php"; 
?>
<html>
    <head>
        <title>Tambah Anggota</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>

        <div class="container">
            <h1>Tambah Anggota</h1>

            <form action="tambah_aksi_anggota.php" method="POST" enctype="multipart/form-data">

                <label>Nama:</label>
                <input type="text" name="nama" required>

                <label>Alamat:</label>
                <textarea name="alamat" required></textarea>

                <label>Email:</label>
                <input type="email" name="email" required>

                <label>Status Keanggotaan:</label>
                <input type="text" name="status_keanggotaan" required>

                <label>Foto Profil:</label>
                <input type="file" name="profil">

                <button class="btn" type="submit">Simpan</button>
            </form>

        </div>

    </body>
</html>