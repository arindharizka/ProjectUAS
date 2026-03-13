<?php
require 'fungsi.php'; // include fungsi.php

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
}
check_session_timeout(); // cek session timeout

$produk = query("SELECT * FROM produkhp"); // query data produk
$monitor = query("SELECT * FROM monitor"); // query data produk
$laptop = query("SELECT * FROM laptop"); // query data produk
$aksesoris = query("
    SELECT a.*, j.nama_jenis 
    FROM aksesoris a 
    JOIN jenis_aksesoris j ON a.id_jenis = j.id
");



?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?php include 'header.php' ?>
    <title>Zero Technology</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.3/css/bootstrap.min.css">
    <style>
        .judul h1 {
            font-size: 2.5rem;
            margin-bottom: 30px;
            color: #343a40;
        }

        .table-responsive {
            margin-top: 20px;
        }

        .table thead {
            background-color: #00b98e !important;
            color: #fff;
        }

        .table th,
        .table td {
            vertical-align: middle;
            text-align: center;
        }

        .table img {
            max-width: 100px;
            height: auto;
        }
    </style>
</head>

<body>
    <div class="container-xxl bg-white p-0">


        <!-- Navbar -->
        <?php include 'navbar.php'; ?>
        <!-- Navbar Ends -->
        <!-- Produk -->
        <section class="admin mt-5" id="admin">
            <div class="container mb-3">
                <div class="judul text-center">
                    <h1>Admin Dashboard</h1>
                    <a href="tambah_hp.php" class="btn btn-primary mb-3">Add Smartphone Data</a>
                    <a href="tambah_acc.php" class="btn btn-primary mb-3">Add Accessory Data</a>
                    <a href="tambah_monitor.php" class="btn btn-primary mb-3">Add TV/Monitor Data</a>
                    <a href="tambah_laptop.php" class="btn btn-primary mb-3">Add Laptop Data</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered border-dark">
                        <thead>
                            <tr>
                                <th colspan="11" class="text-center">Smartphone Data List</th>
                            </tr>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Brand</th>
                                <th scope="col">Name</th>
                                <th scope="col">Type</th>
                                <th scope="col">Color</th>
                                <th scope="col">RAM</th>
                                <th scope="col">ROM</th>
                                <th scope="col">Price</th>
                                <th scope="col">Image</th>
                                <th scope="col">Description</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = 1; // Inisialisasi nomor diluar loop
                            foreach ($produk as $row): ?>
                                <tr>
                                    <th scope="row">
                                        <?= $nomor; ?>
                                    </th>
                                    <td>
                                        <?= $row["merk"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["nama"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["tipe"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["warna"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["ram"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["rom"]; ?>
                                    </td>
                                    <td>
                                        <?= "Rp " . number_format($row["harga"], 0, ',', '.'); ?>
                                    </td>
                                    <td>
                                        <img src="dimg/<?= $row["gambar"] ?>" alt="Smartphone Image">
                                    </td>
                                    <td>
                                        <?= $row["deskripsi"]; ?>
                                    </td>
                                    <td>
                                        <a href="edit_smartphone.php?id=<?= $row["id"]; ?>"
                                            class="btn btn-warning mb-1">Edit</a>
                                        <a href="hapus.php?id=<?= $row["id"]; ?> &jenis_produk=smartphone"
                                            onclick="return confirm('Are you sure you want to delete this data?');"
                                            class="btn btn-danger mb-3">Delete</a>
                                    </td>
                                </tr>
                                <?php $nomor++; // Increment nomor di dalam loop ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Data Aksesoris -->
                <div class="table-responsive">
                    <table class="table table-bordered border-dark">
                        <thead>
                            <tr>
                                <th colspan="11" class="text-center">Accessory Data List</th>
                                <!-- Memperluas sel untuk judul -->
                            </tr>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Type</th>
                                <th scope="col">Color</th>
                                <th scope="col">Warranty</th>
                                <th scope="col">Water Resistance</th>
                                <th scope="col">Price</th>
                                <th scope="col">Image</th>
                                <th scope="col">Description</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = 1; // Inisialisasi nomor diluar loop
                            foreach ($aksesoris as $row): ?>
                                <tr>
                                    <th scope="row">
                                        <?= $nomor; ?>
                                    </th>
                                    <td>
                                        <?= $row["nama"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["nama_jenis"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["warna"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["garansi"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["water_resistance"]; ?>
                                    </td>
                                    <td>
                                        <?= "Rp " . number_format($row["harga"], 0, ',', '.'); ?>
                                    </td>
                                    <td>
                                        <img src="dimg/<?= $row["gambar"] ?>" alt="Accessory Image">
                                    </td>
                                    <td>
                                        <?= $row["deskripsi"]; ?>
                                    </td>
                                    <td>
                                        <a href="edit_aksesoris.php?id=<?= $row["id"]; ?>"
                                            class="btn btn-warning mb-1">Edit</a>
                                        <a href="hapus.php?id=<?= $row["id"]; ?> &jenis_produk=aksesoris"
                                            onclick="return confirm('Are you sure you want to delete this data?');"
                                            class="btn btn-danger">Delete</a>
                                    </td>
                                </tr>
                                <?php $nomor++; // Increment nomor di dalam loop ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Data Monitor -->
                <div class="table-responsive">
                    <table class="table table-bordered border-dark">
                        <thead>
                            <tr>
                                <th colspan="11" class="text-center">Accessory Data List</th>
                                <!-- Memperluas sel untuk judul -->
                            </tr>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Brand</th>
                                <th scope="col">Name</th>
                                <th scope="col">Refresh Ratet</th>
                                <th scope="col">Price</th>
                                <th scope="col">Image</th>
                                <th scope="col">Description</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = 1; // Inisialisasi nomor diluar loop
                            foreach ($monitor as $row): ?>
                                <tr>
                                    <th scope="row">
                                        <?= $nomor; ?>
                                    </th>
                                    <td>
                                        <?= $row["nama"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["merk"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["hz"]; ?>
                                    </td>
                                    <td>
                                        <?= "Rp " . number_format($row["harga"], 0, ',', '.'); ?>
                                    </td>
                                    <td>
                                        <img src="dimg/<?= $row["gambar"] ?>" alt="Monitor Image">
                                    </td>
                                    <td>
                                        <?= $row["deskripsi"]; ?>
                                    </td>
                                    <td>
                                        <a href="editacc.php?id=<?= $row["id"]; ?>" class="btn btn-warning mb-1">Edit</a>
                                        <a href="hapus.php?id=<?= $row["id"]; ?> &jenis_produk=monitor"
                                            onclick="return confirm('Are you sure you want to delete this data?');"
                                            class="btn btn-danger">Delete</a>
                                    </td>
                                </tr>
                                <?php $nomor++; // Increment nomor di dalam loop ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- DATA LAPTOP -->
                <div class="table-responsive">
                    <table class="table table-bordered border-dark">
                        <thead>
                            <tr>
                                <th colspan="11" class="text-center">Laptop Data List</th>
                                <!-- Memperluas sel untuk judul -->
                            </tr>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Brand</th>
                                <th scope="col">Name</th>
                                <th scope="col">CPU</th>
                                <th scope="col">GPU</th>
                                <th scope="col">RAM</th>
                                <th scope="col">Price</th>
                                <th scope="col">Image</th>
                                <th scope="col">Description</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = 1; // Inisialisasi nomor diluar loop
                            foreach ($laptop as $row): ?>
                                <tr>
                                    <th scope="row">
                                        <?= $nomor; ?>
                                    </th>
                                    <td>
                                        <?= $row["merk"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["nama"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["cpu"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["gpu"]; ?>
                                    </td>
                                    <td>
                                        <?= $row["ram"]; ?>
                                    </td>
                                    <td>
                                        <?= "Rp " . number_format($row["harga"], 0, ',', '.'); ?>
                                    </td>
                                    <td>
                                        <img src="dimg/<?= $row["gambar"] ?>" alt="Laptop Image">
                                    </td>
                                    <td>
                                        <?= $row["deskripsi"]; ?>
                                    </td>
                                    <td>
                                        <a href="editacc.php?id=<?= $row["id"]; ?>" class="btn btn-warning mb-1">Edit</a>
                                        <a href="hapus.php?id=<?= $row["id"]; ?> &jenis_produk=laptop"
                                            onclick="return confirm('Are you sure you want to delete this data?');"
                                            class="btn btn-danger">Delete</a>
                                    </td>
                                </tr>
                                <?php $nomor++; // Increment nomor di dalam loop ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <?php include "footer.php" ?>
    </div>
    <!-- End of Content -->
    <!-- Javascript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script>
        // Refresh cookie setiap 4 menit
        setInterval(function () {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'refresh_session.php', true);
            xhr.send();
        }, 4 * 60 * 1000);
    </script>
    <?php include "js_template.php" ?>
</body>

</html>