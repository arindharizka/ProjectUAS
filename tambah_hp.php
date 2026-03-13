<?php

require 'fungsi.php';
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
}
// Tambah data
$sukses = "";
$error = "";

if (isset($_POST["tambah"])) {
    if (tambah($_POST) == true) {
        $sukses = "Data berhasil ditambahkan";
    } else {
        $error = "Data gagal ditambahkan, Data tidak boleh kosong dan harus lengkap";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'header.php' ?>
    <title>Zero Technology</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

</head>

<body>
    <!-- Navbar -->
    <?php include 'navbar.php'; ?>
    <!-- Navbar Ends -->

    <!-- Jumbotron -->
    <section>
        <div class="jumbotron jumbotron-fluid text-center mt-5">
            <div class="container">
                <h1 class="display-4 animate__animated animate__fadeInDown">Selamat Datang Admin</h1>
                <!-- Button Tambah Data -->
            </div>
        </div>
    </section>
    <!-- Jumbotron Ends -->

    <!-- Form Tambah Data -->
    <section class="data">
        <div class="container">
            <h2 class="text-center">Silahkan Input Data Smartphone Sesuai Form</h2>
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-md-8 animate__animated animate__zoomIn">
                    <div class="card shadow-lg">
                        <div class="card-body">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="merk" class="form-label">Merk Produk</label>
                                    <input type="text" class="form-control" id="merk" name="merk" required />
                                </div>
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Produk</label>
                                    <input type="text" class="form-control" id="nama" name="nama" required />
                                </div>
                                <div class="mb-3">
                                    <label for="tipe" class="form-label">Tipe</label>
                                    <input type="text" class="form-control" id="tipe" name="tipe" required />
                                </div>
                                <div class="mb-3">
                                    <label for="warna" class="form-label">Warna</label>
                                    <input type="text" class="form-control" id="warna" name="warna" required />
                                </div>
                                <div class="mb-3">
                                    <label for="ram" class="form-label">RAM</label>
                                    <select class="form-select" name="ram" id="ram" required>
                                        <option value="6">6</option>
                                        <option value="8">8</option>
                                        <option value="12">12</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="rom" class="form-label">STORAGE</label>
                                    <select class="form-select" name="rom" id="rom" required>
                                        <option value="128">128</option>
                                        <option value="256">256</option>
                                        <option value="512">512</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="harga" class="form-label">Harga Rp</label>
                                    <input type="number" class="form-control" id="harga" name="harga" required />
                                </div>
                                <div class="mb-3">
                                    <label for="gambar" class="form-label">Gambar</label>
                                    <input type="file" class="form-control" id="gambar" name="gambar" required />
                                </div>
                                <div class="mb-3">
                                    <label for="desc" class="form-label">Deskripsi</label>
                                    <textarea class="form-control" id="desc" name="desc" rows="3" required></textarea>
                                </div>
                                <div class="d-grid gap-2">
                                    <a href="admin.php" class="btn btn-primary">Kembali</a>
                                    <button type="submit" class="btn btn-primary" name="tambah">Kirim!</button>
                                </div>
                            </form>
                            <?php if ($sukses): ?>
                                <div class='alert alert-success mt-3'>
                                    <?= $sukses; ?>
                                </div>
                            <?php elseif ($error): ?>
                                <div class='alert alert-danger mt-3'>
                                    <?= $error; ?>
                                </div>
                            <?php endif; ?>
                            <a href="admin.php" type="button" class="btn btn-dark mt-3 d-block">Lihat Hasil
                                Data</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
    <script>
        new WOW().init();
    </script>
    <?php include "js_template.php" ?>
</body>

</html>