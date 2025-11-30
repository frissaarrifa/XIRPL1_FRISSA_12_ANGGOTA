<?php 
    include "koneksi.php"; 
?>

<html>
    <head>
        <title>Data Anggota Laundry</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>

        <div class="container">
            <h1>Data Anggota Laundry</h1>
            <a class="btn" href="tambah_anggota.php">+ Tambah Anggota</a>
            <br><br>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Email</th>
                    <th>Profil</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi, "SELECT * FROM anggota");
                while($d = mysqli_fetch_assoc($data)){
                ?>
                <tr>
                    <td><?= $d['id_anggota'] ?></td>
                    <td><?= $d['nama'] ?></td>
                    <td><?= $d['alamat'] ?></td>
                    <td><?= $d['email'] ?></td>

                    <td>
                        <?php if($d['profil']){ ?>
                            <img src="foto_profil/<?= $d['profil'] ?>" width="60">
                        <?php } else { ?>
                            <i>(belum ada foto)</i>
                        <?php } ?>
                    </td>

                    <td><?= $d['status_keanggotaan'] ?></td>

                    <td>
                        <a class="btn" href="edit_anggota.php?id=<?= $d['id_anggota'] ?>">Edit</a>
                        <a class="btn" href="delete_anggota.php?id=<?= $d['id_anggota'] ?>">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>

    </body>
</html>