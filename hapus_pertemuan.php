<?php
include "config.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM pertemuan WHERE id = $id");

header("Location: pertemuan.php");
exit;
?>
