<?php 
if(!isset($pageTitle)) $pageTitle = "Sistem Absensi";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="styles/style.css">
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">ABSENSI</div>

        <a href="index.php" class="menu">Dashboard</a>
        <a href="mahasiswa.php" class="menu">Mahasiswa</a>
        <a href="pertemuan.php" class="menu">Pertemuan</a>
        <a href="absensi.php" class="menu">Absensi</a>
        <a href="rekap.php" class="menu">Rekap</a>
    </aside>

    <!-- MAIN AREA -->
    <main class="content">
        <header class="topbar">
            <div class="top-title"><?= $pageTitle ?></div>
            <div class="top-user">User</div>
        </header>

        <section class="page-area">
