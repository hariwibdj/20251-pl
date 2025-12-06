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
            <p>Detail Data Mahasiswa</p>
            <a href="index.php" class="btn btn-primary">home</a>
        </div>
        <div class="mt-3">
            <?php
            require_once 'koneksi.php';

            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                $query = "SELECT * FROM mahasisw WHERE id='$id'";
                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                    $mhs = mysqli_fetch_assoc($result);
                    ?>
                    <ul class="list-group">
                        <li class="list-group-item"><strong>ID:</strong> <?php echo htmlspecialchars($mhs['id']); ?></li>
                        <li class="list-group-item"><strong>NPM:</strong> <?php echo htmlspecialchars($mhs['npm']); ?></li>
                        <li class="list-group-item"><strong>Nama:</strong> <?php echo htmlspecialchars($mhs['nama']); ?></li>
                        <li class="list-group-item"><strong>Email:</strong> <?php echo htmlspecialchars($mhs['email']); ?></li>
                    </ul>
                    <?php
                } else {
                    echo "<p>Data tidak ditemukan.</p>";
                }
            } else {
                echo "<p>ID tidak diberikan.</p>";
            }
            ?>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>