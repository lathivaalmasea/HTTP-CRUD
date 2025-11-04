<?php
require "koneksi.php";

$query = "SELECT * FROM pendaftar";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kabar Kampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
    <style>
        .card img {
        height: 200px;
        width: 100%;
        object-fit: cover;
        }
    </style>
<body>
    <nav class="navbar navbar-dark bg-dark-subtle">
        <div class="container">
        <a class="navbar-brand fw-bold" style="color: black;">Kabar Kampus</a>
        <div class="d-flex">
            <a href="tambah.php" class="btn btn-success">Form Registrasi</a>
        </div>
        </div>
    </nav>
    <section class="container my-5">
    <h2 class="mb-4">Dashboard Pendaftaran</h2>

    <table class="table text-center align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Gender</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if (mysqli_num_rows($result) == 0) {
            echo "<tr><td colspan='5'>Tidak ada data</td></tr>";
        } else {
            $no = 1;
            while ($data = mysqli_fetch_assoc($result)) {
                echo "
                <tr>
                    <td><strong>{$data['id']}</strong></td>
                    <td>{$data['nama']}</td>
                    <td>{$data['jurusan']}</td>
                    <td>{$data['gender']}</td>
                    <td>
                        <a href='detail.php?id={$data['id']}' class='btn btn-primary btn-sm'>
                            <i class='bi bi-eye'></i>
                        </a>
                        <a href='update.php?id={$data['id']}' class='btn btn-warning btn-sm'>
                            <i class='bi bi-pencil'></i>
                        </a>
                        <a href='delete.php?id={$data['id']}' class='btn btn-danger btn-sm'
                           onclick='return confirm(\"Apakah kamu yakin ingin menghapus data ini?\")'>
                            <i class='bi bi-trash'></i>
                        </a>
                    </td>
                </tr>";
                $no++;
            }
        }
        ?>
        </tbody>
    </table>
</section>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
    integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
    crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
    integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
    crossorigin="anonymous"></script>
</body>
</html>