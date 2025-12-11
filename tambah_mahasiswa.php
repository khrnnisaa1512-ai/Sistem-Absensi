<?php
include "config.php";

$nama  = trim($_POST['nama']);
$npm   = trim($_POST['npm']);
$kelas = trim($_POST['kelas']);

if ($nama == "" || $npm == "" || $kelas == "") {
    die("Data tidak boleh kosong.");
}

$stmt = $conn->prepare("INSERT INTO mahasiswa (nama, npm, kelas) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nama, $npm, $kelas);
$stmt->execute();

header("Location: mahasiswa.php");
exit();
?>
