<?php
include "config.php";

$ke = $_POST['pertemuan_ke'];
$tgl = $_POST['tanggal'];

mysqli_query($conn, "INSERT INTO pertemuan (pertemuan_ke, tanggal) 
                     VALUES ('$ke', '$tgl')");

header("Location: pertemuan.php");
exit;
?>
