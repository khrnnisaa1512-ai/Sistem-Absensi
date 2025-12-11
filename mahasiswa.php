<?php
include "auth.php";
include "config.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="styles/style.css">
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="main-content">

    <h1>Data Mahasiswa</h1>

    <!-- CARD FORM TAMBAH -->
    <div class="card">
        <h2>Tambah Mahasiswa</h2>

        <form action="tambah_mahasiswa.php" method="POST" class="form-row">
            <input type="text" name="nama" placeholder="Nama" required>
            <input type="text" name="npm" placeholder="NPM" required>
            <input type="text" name="kelas" placeholder="Kelas" required>

            <button type="submit" class="btn-primary">Tambah</button>
        </form>
    </div>

    <!-- CARD DAFTAR MAHASISWA -->
    <div class="card">
        <h2>Daftar Mahasiswa</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NPM</th>
                        <th>Kelas</th>
                        <th>Opsi</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $m = mysqli_query($conn,"SELECT * FROM mahasiswa ORDER BY id DESC");
                while($row = mysqli_fetch_assoc($m)){
                    echo "<tr>";
                    echo "<td>".$row['nama']."</td>";
                    echo "<td>".$row['npm']."</td>";
                    echo "<td>".$row['kelas']."</td>";
                    echo "<td class='table-action'>
                            <a class='btn-edit' href='edit_mahasiswa.php?id=".$row['id']."'>Edit</a>
                            <a class='btn-hapus' href='hapus_mahasiswa.php?id=".$row['id']."' 
                               onclick=\"return confirm('Yakin ingin menghapus data ini?')\">
                               Hapus
                            </a>
                          </td>";
                    echo "</tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
