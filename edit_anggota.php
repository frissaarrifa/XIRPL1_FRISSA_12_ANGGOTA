<?php
    include "koneksi.php";

    $id = $_GET['id'];
    $data = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota='$id'");
    $d = mysqli_fetch_assoc($data);
?>
<html>
    <head>
        <title>Edit Anggota</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>

        <div class="container">
            <h1>Edit Anggota</h1>

            <form action="update_anggota.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?= $d['id_anggota'] ?>">

                <label>Nama:</label>
                <input type="text" name="nama" value="<?= $d['nama'] ?>" required>

                <label>Alamat:</label>
                <textarea name="alamat" required><?= $d['alamat'] ?></textarea>

                <label>Email:</label>
                <input type="email" name="email" value="<?= $d['email'] ?>" required>

                <label>Status Keanggotaan:</label>
                <input type="text" name="status_keanggotaan" value="<?= $d['status_keanggotaan'] ?>" required>

                <label>Foto Saat Ini:</label><br>
                <img src="foto_profile/<?= $d['profil'] ?>" width="80"><br><br>

                <label>Ganti Foto (Opsional):</label>
                <input type="file" name="profil">

                <button class="btn" type="submit">Update</button>
            </form>

        </div>

    </body>
</html>