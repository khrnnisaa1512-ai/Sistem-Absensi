<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pertemuan</title>
    <link rel="stylesheet" href="styles/style.css">
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

<h1>Pertemuan</h1>

<h2>Tambah Pertemuan</h2>
<form action="tambah_pertemuan.php" method="POST">
    <input type="text" name="pertemuan_ke" placeholder="Pertemuan Ke">
    <input type="date" name="tanggal">
    <button type="submit">Tambah</button>
</form>

<h2>Daftar Pertemuan</h2>
<table>
    <tr>
        <th>Pertemuan Ke</th>
        <th>Tanggal</th>
        <th>Opsi</th>
    </tr>

    <?php
    $result = mysqli_query($conn,"SELECT * FROM pertemuan ORDER BY id DESC");
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['pertemuan_ke']."</td>";
        echo "<td>".$row['tanggal']."</td>";
        echo "<td><a href='hapus_pertemuan.php?id=".$row['id']."'>Hapus</a></td>";
        echo "</tr>";
    }
    ?>
</table>

</div>
</body>
</html>
