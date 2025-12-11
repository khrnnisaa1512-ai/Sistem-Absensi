<?php
include "config.php";

$id    = $_POST['id'];
$nama  = $_POST['nama'];
$npm   = $_POST['npm'];
$kelas = $_POST['kelas'];

mysqli_query($conn, "UPDATE mahasiswa SET 
    nama='$nama', 
    npm='$npm', 
    kelas='$kelas' 
    WHERE id=$id
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <!-- LOAD SWEETALERT2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>

<script>
Swal.fire({
    title: 'Berhasil!',
    text: 'Data mahasiswa berhasil diupdate.',
    icon: 'success',
    confirmButtonColor: '#7b5cd6',
    timer: 1800,
    timerProgressBar: true,
    showConfirmButton: false
}).then(() => {
    window.location = 'mahasiswa.php';
});
</script>

</body>
</html>
