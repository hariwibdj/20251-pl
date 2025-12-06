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
        <p class="text-center">Data Mahasiswa</p>
        <div class="justify-content-end d-flex">
            <a href="addmhs.php" class="btn btn-primary mb-3">Tambah Data Mahasiswa</a>
        </div>
        <table class="table table-striped mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NPM</th>
                    <th>NAMA</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require_once 'koneksi.php';
                $query = "SELECT * FROM mahasisw";
                $result = mysqli_query($conn, $query);
                while ($mhs = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($mhs['id']); ?></td>
                        <td><?php echo htmlspecialchars($mhs['npm']); ?></td>
                        <td><?php echo htmlspecialchars($mhs['nama']); ?></td>
                        <td><?php echo htmlspecialchars($mhs['email']); ?></td>
                        <td>
                            <a href="detailmhs.php?id=<?= $mhs['id']; ?>" class="btn btn-info">detail</a>
                            <a href="editemhs.php?id=<?= $mhs['id']; ?>" class="btn btn-warning">edit</a>
                            <a href="hapusmhs.php?id=<?= $mhs['id']; ?>" class="btn btn-danger"
                                onclick="return confirm('Anda yakin ingin hapus data dengan nama : <?= $mhs['nama']; ?> ?');">hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>