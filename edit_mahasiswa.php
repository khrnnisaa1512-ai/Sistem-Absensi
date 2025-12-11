<?php
include "auth.php";
include "config.php";

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
$data = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="styles/style.css">
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="main-content">

    <h1>Edit Mahasiswa</h1>

    <div class="card">
        <h2>Perbarui Data</h2>

        <form action="update_mahasiswa.php" method="POST" class="form-row">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <input type="text" name="nama" value="<?= $data['nama'] ?>" required>
            <input type="text" name="npm" value="<?= $data['npm'] ?>" required>
            <input type="text" name="kelas" value="<?= $data['kelas'] ?>" required>

            <button type="submit" class="btn-primary">Update</button>
        </form>
    </div>

</div>

</body>
</html>
