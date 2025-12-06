<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="justify-content-between d-flex">
            <p>Form Input Data Mahasiswa</p>
            <a href="index.php" class="btn btn-primary">home</a>
        </div>

        <div class="">
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="npm" class="form-label">NPM</label>
                    <input type="text" class="form-control" id="npm" name="npm" required>
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <button type="submit" class="btn btn-primary" name="simpan">Simpan</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </form>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
if (isset($_POST['simpan'])) {
    require_once 'koneksi.php';

    $npm = $_POST['npm'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];

    $cekdata = mysqli_query($conn, "SELECT * FROM mahasisw WHERE npm='$npm'");
    if (mysqli_num_rows($cekdata) > 0) {
        echo "<script>alert('NPM sudah terdaftar!'); history.back();</script>";
        exit();
    } else {


        $query = "INSERT INTO mahasisw (npm, nama, email) VALUES ('$npm', '$nama', '$email')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            header("Location: index.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>