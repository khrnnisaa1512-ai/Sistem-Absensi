<?php
include "config.php";

$id_pertemuan = $_POST['id_pertemuan'];
$status_arr   = $_POST['status']; 

$del = $conn->prepare("DELETE FROM absensi WHERE id_pertemuan = ?");
$del->bind_param("i", $id_pertemuan);
$del->execute();

$stmt = $conn->prepare(
    "INSERT INTO absensi (id_mahasiswa, id_pertemuan, status) VALUES (?, ?, ?)"
);

foreach ($status_arr as $id_mhs => $st) {
    $stmt->bind_param("iis", $id_mhs, $id_pertemuan, $st);
    $stmt->execute();
}

header("Location: absensi.php?msg=Absensi berhasil disimpan");
exit;
?>
