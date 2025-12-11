<?php
include "config.php";

$id = $_GET['id'];

// hapus data berdasarkan id
mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");

header("Location: mahasiswa.php");
exit();
?>
