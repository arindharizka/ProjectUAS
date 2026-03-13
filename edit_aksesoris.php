<?php

require 'fungsi.php';

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
}

$id = $_GET['id'];
$jenis = query("SELECT id, nama_jenis FROM jenis_aksesoris");

$edit = query("SELECT * FROM aksesoris WHERE id = $id")[0];
$current_id_jenis = $edit['id_jenis'];

// Tambah data
$sukses = "";
$error = "";

if (isset($_POST["tambah"])) {
    if (editacc($_POST) == true) {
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
</head>

<body>
    <!-- Navbar -->
    <?php include 'navbar.php'; ?>
    <!-- Navbar Ends -->

    <!-- Jumbotron -->
    <section>
        <div class="jumbotron jumbotron-fluid text-center mt-5">
            <div class="container">
                <h1 class="display-4">Selamat Datang Admin</h1>
                <p class="lead">Ini adalah halaman Tambah Data</p>

                <!-- Button Tambah Data -->
                <a href="admin.php" class="btn btn-primary mb-3">Kembali</a>
            </div>
        </div>
    </section>
    <!-- Jumbotron Ends -->

    <!-- Form Tambah Data -->
    <section class="data">
        <div class="container">
            <h2 class="text-center">Membuat Form di dalam tabel</h2>
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $edit['id'] ?>">
                            <input type="hidden" name="gambarLama" value="<?= $edit['gambar'] ?>">
                            <tr>
                                <td>Nama Produk</td>
                                <td>
                                    <input type="text" class="form-control" id="nama" name="nama" required
                                        value="<?= $edit['nama'] ?>" />
                                </td>
                            </tr>
                            <tr>
                                <td>Jenis</td>
                                <td>
                                    <select class="form-control" id="id_jenis" name="id_jenis" required>
                                        <?php foreach ($jenis as $types): ?>
                                            <option value="<?= $types['id']; ?>" <?= $types['id'] == $current_id_jenis ? 'selected' : ''; ?>>
                                                <?= $types['nama_jenis']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Warna</td>
                                <td>
                                    <input type="text" class="form-control" id="warna" name="warna" required
                                        value="<?= $edit['warna'] ?>" />
                                </td>
                            </tr>
                            <tr>
                                <td>Garansi</td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="garansi" id="garansi12"
                                            value="12 bulan" <?= ($edit['garansi'] == '12 bulan') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="garansi12">
                                            12 Bulan
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="garansi" id="garansi24"
                                            value="24 bulan" <?= ($edit['garansi'] == '24 bulan') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="garansi24">
                                            24 Bulan
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="garansi" id="garansi36"
                                            value="36 bulan" <?= ($edit['garansi'] == '36 bulan') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="garansi36">
                                            36 Bulan
                                        </label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Water Resistance</td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="waterResistance"
                                            name="water_resistance" <?= ($edit['water_resistance'] == "Tahan air") ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="waterResistance">
                                            Tahan Air (Water Resistance)
                                        </label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Harga Rp</td>
                                <td>
                                    <input type="number" class="form-control" id="harga" name="harga" required
                                        value="<?= $edit['harga'] ?>" />
                                </td>
                            </tr>
                            <tr>
                                <td>Gambar</td>
                                <td>
                                    <input type="file" class="form-control" id="gambar" name="gambar" />
                                    <img src="dimg/<?= $edit['gambar'] ?>" alt="" width="400px">
                                </td>
                            </tr>
                            <tr>
                                <td>Deskripsi</td>
                                <td>
                                    <textarea class="form-control" id="desc" name="desc" rows="2"
                                        required><?= $edit['deskripsi'] ?></textarea>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="2" align="center">
                                    <button type="submit" class="btn btn-primary" name="tambah">
                                        Kirim!
                                    </button>
                                </td>
                            </tr>
                        </form>
                        <?php
                        if ($sukses) {
                            echo "<div class='alert alert-success mt-3'>$sukses</div>";
                        } else if ($error) {
                            echo "<div class='alert alert-danger mt-3'>$error</div>";
                        }
                        ?>
                    </table>
                    <a href="admin.php" type="button"
                        class="btn btn-primary d-flex justify-content-center align-items-center">Lihat Hasil
                        Data</a>
                </div>
            </div>
        </div>
    </section>


    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>