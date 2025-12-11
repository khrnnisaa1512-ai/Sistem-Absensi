<?php 
include "config.php"; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi</title>
    <link rel="stylesheet" href="styles/style.css">
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

<h1>Rekap Absensi</h1>

<!-- FILTER PER PERTEMUAN -->
<?php
$selected = isset($_GET['pertemuan']) ? $_GET['pertemuan'] : '';
?>

<form method="GET" style="margin-bottom: 20px;">
    <label style="font-size:16px; font-weight:600;">Pilih Pertemuan :</label>
    <select name="pertemuan" onchange="this.form.submit()" 
            style="padding:8px; border-radius:6px; border:1px solid #c6b4f5; margin-left:10px;">
        
        <option value="">Semua Pertemuan</option>

        <?php
        $p = mysqli_query($conn, "SELECT * FROM pertemuan ORDER BY id ASC");
        while ($row = mysqli_fetch_assoc($p)) {
            $sel = ($selected == $row['id']) ? "selected" : "";
            echo "<option value='".$row['id']."' $sel>
                    Pertemuan ".$row['pertemuan_ke']." (".$row['tanggal'].")
                  </option>";
        }
        ?>
    </select>
</form>


<table>
    <tr>
        <th>Pertemuan</th>
        <th>Tanggal</th>
        <th>Nama</th>
        <th>NPM</th>
        <th>Status</th>
    </tr>

<?php

$sql = "SELECT 
            pertemuan.pertemuan_ke, 
            pertemuan.tanggal,
            mahasiswa.nama, 
            mahasiswa.npm, 
            absensi.status
        FROM absensi
        JOIN mahasiswa ON absensi.id_mahasiswa = mahasiswa.id
        JOIN pertemuan ON absensi.id_pertemuan = pertemuan.id";

if ($selected != '') {
    $sql .= " WHERE pertemuan.id = '$selected' ";
}

$sql .= " ORDER BY pertemuan.id DESC";

$q = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($q)) {
    echo "<tr>";
    echo "<td>".$row['pertemuan_ke']."</td>";
    echo "<td>".$row['tanggal']."</td>";
    echo "<td>".$row['nama']."</td>";
    echo "<td>".$row['npm']."</td>";
    echo "<td>".$row['status']."</td>";
    echo "</tr>";
}
?>
</table>

</div>
</body>
</html>
