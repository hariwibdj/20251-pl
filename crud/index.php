<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.bootstrap5.css">
</head>

<body>
    <div class="container">
        <p class="text-center">Data Mahasiswa</p>
        <div class="justify-content-end d-flex">
            <a href="addmhs.php" class="btn btn-primary mb-3">Tambah Data Mahasiswa</a>
        </div>
        <table id="example" class="table table-striped">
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



    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script> -->

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.bootstrap5.js"></script>



    <script>
        $(document).ready(function () {
            $('#example').DataTable();
        }); 
    </script>
</body>

</html>