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
        <?php
        require_once 'koneksi.php';
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $query = "SELECT * FROM mahasisw WHERE id='$id'";
            $result = mysqli_query($conn, $query);
            if (mysqli_num_rows($result) > 0) {
                $mhs = mysqli_fetch_assoc($result);
            } else {
                echo "<script>alert('Data tidak ditemukan!'); window.location.href='index.php';</script>";
                exit();
            }
        } else {
            echo "<script>alert('ID tidak diberikan!'); window.location.href='index.php';</script>";
            exit();
        }
        ?>


        <div class="">
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="npm" class="form-label">NPM</label>
                    <input type="text" class="form-control" id="npm" name="npm" value="<?= $mhs['npm']; ?>" disabled
                        required>
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= $mhs['nama']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= $mhs['email']; ?>"
                        required>
                </div>
                <button type="submit" class="btn btn-primary" name="update">Update</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </form>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
if (isset($_POST['update'])) {
    require_once 'koneksi.php';
    $id = $_GET['id'];
    $npm = $_POST['npm'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];

    $query = "UPDATE mahasisw SET nama='$nama', email='$email' WHERE id='$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>