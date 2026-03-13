<?php
require 'fungsi.php';

$id = $_GET["id"];
$totalharga = $_GET["totalharga"];
$jenis_produk = $_GET['jenis_produk'];
$bundling_products = explode(',', $_GET['bundling_products']);
$c_country = $_GET['c_country'];
$c_fname = $_GET['c_fname'];
$c_lname = $_GET['c_lname'];
$c_companyname = $_GET['c_companyname'];
$c_address = $_GET['c_address'];
$c_state_country = $_GET['c_state_country'];
$c_postal_zip = $_GET['c_postal_zip'];
$c_email_address = $_GET['c_email_address'];
$c_phone = $_GET['c_phone'];
$c_order_notes = $_GET['c_order_notes'];

if ($jenis_produk == 'smartphone') {
    $kredit = query("SELECT * FROM produkhp WHERE id = '$id'")[0];
} elseif ($jenis_produk == 'aksesoris') {
    $kredit = query("SELECT * FROM aksesoris WHERE id = '$id'")[0];
} elseif ($jenis_produk == 'monitor') {
    $kredit = query("SELECT * FROM monitor WHERE id = '$id'")[0];
} elseif ($jenis_produk == 'laptop') {
    $kredit = query("SELECT * FROM laptop WHERE id = '$id'")[0];
}

// Bundling products details
$bundling_products_details = [
    'buds2pro' => ['name' => 'Galaxy Buds Pro 2', 'price' => 4999000],
    'softcase' => ['name' => 'Galaxy S24 Ultra Flipsuit Case', 'price' => 490000],
    'wireless_charger' => ['name' => 'Wireless Charger', 'price' => 299900],
    'screen_protector' => ['name' => 'Screen Protector', 'price' => 199900],
    'earphones' => ['name' => 'Galaxy Earphones', 'price' => 999000]
];

$paket_bundling = false;
// Calculate total price including bundling products
foreach ($bundling_products as $product) {
    if (!empty($product) && isset($bundling_products_details[$product])) {
        $totalharga += $bundling_products_details[$product]['price'];
        $paket_bundling = true;
    }
}

if ($paket_bundling) {
    $totalharga *= 0.95;
}


// hitung uang muka
$uangMuka = 0;
$sisaHarga = 0;
$jangkaAngsuran = 0;
$bungaFlat = 0;
$bungaPerbulan = 0;
$angsuranPokok = 0;
$angsuranBunga = 0;
$totalAngsuran = 0;
$tampilkanTabel = false;

if (isset($_POST["hitung"])) {
    $uangMuka = $totalharga * $_POST["uangMuka"] / 100;
    $sisaHarga = $totalharga - $uangMuka;
    $sisaHargaOri = $totalharga - $uangMuka;
    $jangkaAngsuran = $_POST["jangkaWaktu"];
    $bungaFlat = $_POST["bungaFlat"];
    $bungaPerbulan = $bungaFlat / 12;
    $angsuranPokok = $sisaHarga / $jangkaAngsuran;
    $angsuranBunga = $bungaPerbulan * $sisaHarga / 100;
    $totalAngsuran = $angsuranPokok + ($bungaPerbulan * $sisaHarga / 100);
    $tampilkanTabel = true;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?php include 'header.php' ?>
    <style>
        :root {
            --primary: #00b98e;
            --secondary: #ff6922;
            --light: #effdf5;
            --dark: #0e2e50;
        }


        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .card {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
        }

        .judul h2 {
            color: var(--primary);
            font-weight: 700;
        }

        .foto-barang img {
            border-radius: 8px;

        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .table th,
        .table td {
            padding: 12px 15px;
            border: 1px solid var(--light);
        }

        .table thead th {
            background-color: var(--primary);
            color: #fff;
            text-align: center;
        }

        .table tbody tr {
            background-color: #fff;
            border-bottom: 1px solid var(--light);
        }

        .table tbody tr:nth-of-type(even) {
            background-color: var(--light);
        }

        .btn-primary {
            background-color: var(--primary);
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--dark);
        }

        .info-bunga {
            background-color: var(--light);
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .hasil-simulasi {
            margin-top: 40px;
        }

        .tabel-pembayaran {
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .foto-barang img {
                width: 100%;
            }
        }
    </style>
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <?php include 'navbar.php'; ?>
        <section class="barang">
            <div class="container">
                <div class="barang-kredit card border-1">
                    <div class="judul text-center mt-2">
                        <h2>BARANG KREDIT</h2>
                    </div>
                    <div class="foto-barang d-flex justify-content-center mt-3">
                        <img src="dimg/<?= $kredit["gambar"] ?>" alt="" class="img-fluid" width="400px">
                    </div>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <table class="table table-bordered">
                            <tr>
                                <td>Nama Produk</td>
                                <td><?= $kredit["nama"]; ?></td>
                            </tr>
                            <tr>
                                <td>Total Harga</td>
                                <td><?= "Rp " . number_format($totalharga, 0, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td>Uang Muka</td>
                                <td>
                                    <select name="uangMuka" id="uangMuka" required>
                                        <?php
                                        $uang_muka = [30, 40, 50, 60, 70, 80, 90, 100];
                                        foreach ($uang_muka as $option) {
                                            $label = "$option%";
                                            echo "<option value='$option'>$label</option>";
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Bunga Pinjaman Flat</td>
                                <td>
                                    <select name="bungaFlat" id="bungaFlat" required>
                                        <?php
                                        $bunga_flat = [5, 6, 7, 8, 9, 10];
                                        foreach ($bunga_flat as $opsiBunga) {
                                            $labelBunga = "$opsiBunga%";
                                            echo "<option value='$opsiBunga'>$labelBunga</option>";
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Jangka Waktu Pinjaman (x)</td>
                                <td>
                                    <input type="number" class="form-control" id="jangkaWaktu" name="jangkaWaktu"
                                        min="1" required />
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" align="center">
                                    <button type="submit" class="btn btn-primary" name="hitung">
                                        Mulai Simulasi!
                                    </button>
                                </td>
                            </tr>
                        </table>
                    </form>
                </div>
                <div class="hasil-simulasi">
                    <div class="info-bunga">
                        <h2 class="text-center">HASIL SIMULASI</h2>
                        <table class="table table-bordered">
                            <tr>
                                <td>Nama Produk</td>
                                <td><?= $kredit["nama"]; ?></td>
                            </tr>
                            <tr>
                                <td>Total Harga</td>
                                <td><?= "Rp " . number_format($totalharga, 0, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td>Total Uang Muka</td>
                                <td><?= "Rp " . number_format($uangMuka, 0, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td>Sisa Bayar</td>
                                <td><?= "Rp " . number_format($sisaHarga, 0, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td>Jangka Waktu Angsuran</td>
                                <td><?= $jangkaAngsuran; ?></td>
                            </tr>
                            <tr>
                                <td>Bunga Pertahun</td>
                                <td><?= "$bungaFlat%"; ?></td>
                            </tr>
                            <tr>
                                <td>Angsuran Pokok/Bulan</td>
                                <td><?= "Rp " . number_format($angsuranPokok, 0, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td>Angsuran Bunga/Bulan</td>
                                <td><?= "Rp " . number_format($angsuranBunga, 0, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td>Total Angsuran/Bulan</td>
                                <td><?= "Rp " . number_format($totalAngsuran, 0, ',', '.'); ?></td>
                            </tr>
                        </table>
                    </div>
                    <?php if ($tampilkanTabel): ?>
                        <div class="tabel-pembayaran">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center">
                                        <th colspan="5">TABEL PEMBAYARAN ANGSURAN</th>
                                    </tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Angsuran Pokok</th>
                                    <th scope="col">Angsuran Bunga</th>
                                    <th scope="col">Total Angsuran/Bulan</th>
                                    <th scope="col">Saldo Sisa Bayar</th>
                                </thead>
                                <tbody>
                                    <?php
                                    for ($i = 1; $i <= $jangkaAngsuran; $i++) {
                                        $saldoSisa = $sisaHarga - $angsuranPokok;
                                        $sisaHarga = $saldoSisa;
                                        echo "<tr>";
                                        echo "<td>$i</td>";
                                        echo "<td>" . "Rp " . number_format($angsuranPokok, 0, ',', '.') . "</td>";
                                        echo "<td>" . "Rp " . number_format($angsuranBunga, 0, ',', '.') . "</td>";
                                        echo "<td>" . "Rp " . number_format($totalAngsuran, 0, ',', '.') . "</td>";
                                        echo "<td>" . "Rp " . number_format($saldoSisa, 0, ',', '.') . "</td>";
                                        echo "</tr>";
                                    }
                                    ?>
                                    <tr>
                                        <th scope="row">Total</th>
                                        <td><?= "Rp " . number_format($angsuranPokok * $jangkaAngsuran, 0, ',', '.'); ?>
                                        </td>
                                        <td><?= "Rp " . number_format($angsuranBunga * $jangkaAngsuran, 0, ',', '.'); ?>
                                        </td>
                                        <td><?= "Rp " . number_format($totalAngsuran * $jangkaAngsuran, 0, ',', '.'); ?>
                                        </td>
                                        <td><?= "Rp " . number_format($saldoSisa, 0, ',', '.'); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="text-center my-3">
                    <form action="thanks_credit.php" method="POST">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <input type="hidden" name="jenis_produk" value="<?= $jenis_produk ?>">
                        <input type="hidden" name="totalharga" value="<?= $totalharga ?>">
                        <input type="hidden" name="payment_method" value="kredit">
                        <input type="hidden" name="bundling_products" value="<?= $_GET['bundling_products'] ?>">
                        <input type="hidden" name="c_country" value="<?= $c_country ?>">
                        <input type="hidden" name="c_fname" value="<?= $c_fname ?>">
                        <input type="hidden" name="c_lname" value="<?= $c_lname ?>">
                        <input type="hidden" name="c_companyname" value="<?= $c_companyname ?>">
                        <input type="hidden" name="c_address" value="<?= $c_address ?>">
                        <input type="hidden" name="c_state_country" value="<?= $c_state_country ?>">
                        <input type="hidden" name="c_postal_zip" value="<?= $c_postal_zip ?>">
                        <input type="hidden" name="c_email_address" value="<?= $c_email_address ?>">
                        <input type="hidden" name="c_phone" value="<?= $c_phone ?>">
                        <input type="hidden" name="c_order_notes" value="<?= $c_order_notes ?>">
                        <input type="hidden" name="sisa_bayar" value="<?= $sisaHargaOri ?>">
                        <input type="hidden" name="jangka_angsuran" value="<?= $jangkaAngsuran ?>">
                        <input type="hidden" name="bunga_flat" value="<?= $bungaFlat ?>">
                        <input type="hidden" name="total_angsuran" value="<?= $totalAngsuran ?>">
                        <button type="submit" class="btn btn-primary py-2 px-3">Buy Product</button>
                    </form>
                </div>
            </div>
        </section>

        <div><?php include "footer.php" ?></div>
    </div>

    <?php include "js_template.php" ?>
</body>

</html>