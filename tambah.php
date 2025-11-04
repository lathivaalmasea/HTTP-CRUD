<?php
require "koneksi.php";

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $nohp = $_POST['no_hp'];
    $password = $_POST['password'];
    $jurusan = $_POST['jurusan'];
    $minat_topik = isset($_POST['minat_topik']) ? implode(', ', $_POST['minat_topik']) : '';
    $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
    $alasan = $_POST['alasan'];

    $query = "INSERT INTO pendaftar (nama, email, no_hp, password, jurusan, minat_topik, gender, alasan) VALUES ('$nama','$email','$no_hp','$password','$jurusan','$minat_topik','$gender','$alasan')";
    if($koneksi->query($query)){
        echo"<script>alert('Data berhasil disimpan!');</script>";
        header("location:index.php");
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan data: " . $koneksi->error . "');</script>";
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Pendaftaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark-subtle">
        <div class="container">
        <a class="navbar-brand fw-bold" style="color:black;">Kabar Kampus</a>
        <div class="d-flex">
            <a href="index.php" class="btn btn-danger">Kembali</a>
        </div>
        </div>
    </nav>
    <div class="container mt-4">
        <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm p-4">
            <h3 class="mb-3 text-center">Formulir Pendaftaran Akun</h3><hr>
            <form action="tambah.php" id="formDaftar" method="POST">
                <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama Anda">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" name="email" class="form-control" placeholder="contoh@email.com">
                </div>
                </div>
                <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxx">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password Akun</label>
                    <input type="password" name="password" class="form-control">
                </div>
                </div>
                <div class="mb-3">
                <label class="form-label">Jurusan</label>
                <select class="form-select" name="jurusan">
                    <option value="">Pilih Jurusan ...</option>
                    <option>Informatika</option>
                    <option>Sistem Informasi</option>
                    <option>Manajemen</option>
                    <option>Akuntansi</option>
                </select>
                </div>
                <div class="mb-3">
                <label class="form-label">Minat Topik (Bisa pilih lebih dari satu)</label><br>
                <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Event Kampus" id="topik1">
                <label class="form-check-label" for="topik1">Event Kampus</label><br>
                <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Teknologi" id="topik2">
                <label class="form-check-label" for="topik2">Teknologi</label><br>
                <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Politik" id="topik3">
                <label class="form-check-label" for="topik3">Politik</label><br>
                <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Musik" id="topik4">
                <label class="form-check-label" for="topik4">Musik</label><br>
                </div>
                <div class="mb-3">
                <label class="form-label">Gender</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" id="laki" value="Laki-laki">
                    <label class="form-check-label" for="flexRadioDefault1">Laki-laki</label><br>
                    <input class="form-check-input" type="radio" name="gender" id="perempuan" value="Perempuan">
                    <label class="form-check-label" for="flexRadioDefault1">Perempuan</label><br>
                </div>
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Alasan Bergabung</label>
                    <textarea class="form-control" name="alasan" id="exampleFormControlTextarea1" rows="3"></textarea>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary flex-fill" name="submit" value="Daftar Sekarang">Daftar Sekarang</button>
                    <button type="reset" class="btn btn-danger px-4" value="Reset">Reset</button>
                </div>
            </form>
            </div>
        </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
        crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>
</html>