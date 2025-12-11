<?php
include "auth.php";
include "config.php";

$jumlah_mahasiswa = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM mahasiswa"))[0];
$jumlah_pertemuan = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pertemuan"))[0];
$jumlah_absensi   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM absensi"))[0];
$jumlah_rekap     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM absensi"))[0];
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<a href="logout.php" class="logout-floating">Logout </a>

<div class="main-content">

<h1>Dashboard</h1>
<p>Ringkasan data hari ini</p>

<div class="dashboard-cards">

    <div class="dash-card">
        <div class="dash-title">Mahasiswa</div>
        <div class="dash-number"><?= $jumlah_mahasiswa ?></div>
    </div>

    <div class="dash-card">
        <div class="dash-title">Pertemuan</div>
        <div class="dash-number"><?= $jumlah_pertemuan ?></div>
    </div>

    <div class="dash-card">
        <div class="dash-title">Absensi</div>
        <div class="dash-number"><?= $jumlah_absensi ?></div>
    </div>

    <div class="dash-card">
        <div class="dash-title">Rekap</div>
        <div class="dash-number"><?= $jumlah_rekap ?></div>
    </div>

</div>

</div>

</body>
</html>
