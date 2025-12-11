<?php
include "auth.php";
include "config.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi</title>
    <link rel="stylesheet" href="styles/style.css">
</head>

<body>

<?php include "sidebar.php"; ?>
<?php if (isset($_GET['msg'])): ?>
<div class="alert">
    <?= htmlspecialchars($_GET['msg']); ?>
</div>
<?php endif; ?>

<div class="content">

<h1>Absensi</h1>

<form action="simpan_absensi.php" method="POST">

<label>Pertemuan :</label>
<select name="id_pertemuan">
<?php
$p = mysqli_query($conn,"SELECT * FROM pertemuan ORDER BY id DESC");
while($row = mysqli_fetch_assoc($p)){
    echo "<option value='".$row['id']."'>
            Pertemuan ".$row['pertemuan_ke']." (".$row['tanggal'].")
          </option>";
}
?>
</select>

<h2>Daftar Mahasiswa</h2>

<table>
    <tr>
        <th>Nama</th>
        <th>NPM</th>
        <th>Status</th>
    </tr>

    <?php
    $m = mysqli_query($conn,"SELECT * FROM mahasiswa");
    while($row = mysqli_fetch_assoc($m)){
        echo "<tr>";
        echo "<td>".$row['nama']."</td>";
        echo "<td>".$row['npm']."</td>";
        echo "<td>
            <select name='status[".$row['id']."]'>
                <option value='Hadir'>Hadir</option>
                <option value='Tidak Hadir'>Tidak Hadir</option>
                <option value='Izin'>Izin</option>
                <option value='Sakit'>Sakit</option>
                <option value='Terlambat'>Terlambat</option>
            </select>
        </td>";
        echo "</tr>";
    }
    ?>
</table>

<button type="submit">Simpan</button>

</form>

</div>
</body>
</html>
