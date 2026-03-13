<?php
require 'fungsi.php';

// Retrieve order details from POST or GET
$id = $_POST["id"] ?? $_GET["id"];
$jenis_produk = $_POST['jenis_produk'] ?? $_GET['jenis_produk'];
$totalharga = $_POST['totalharga'] ?? $_GET['totalharga'];
$payment_method = $_POST['payment_method'] ?? $_GET['payment_method'];
$bundling_products = explode(',', $_POST['bundling_products'] ?? $_GET['bundling_products']);

// Retrieve other form data
$c_country = $_POST['c_country'] ?? $_GET['c_country'];
$c_fname = $_POST['c_fname'] ?? $_GET['c_fname'];
$c_lname = $_POST['c_lname'] ?? $_GET['c_lname'];
$c_companyname = $_POST['c_companyname'] ?? $_GET['c_companyname'];
$c_address = $_POST['c_address'] ?? $_GET['c_address'];
$c_state_country = $_POST['c_state_country'] ?? $_GET['c_state_country'];
$c_postal_zip = $_POST['c_postal_zip'] ?? $_GET['c_postal_zip'];
$c_email_address = $_POST['c_email_address'] ?? $_GET['c_email_address'];
$c_phone = $_POST['c_phone'] ?? $_GET['c_phone'];
$c_order_notes = $_POST['c_order_notes'] ?? $_GET['c_order_notes'];
$sisaHarga = $_POST['sisa_bayar'] ?? $_GET['sisa_bayar'];
$bunga_flat = $_POST['bunga_flat'] ?? $_GET['bunga_flat'];
$jangkaAngsuran = $_POST['jangka_angsuran'] ?? $_GET['jangka_angsuran'];
$angsuranPerBulan = $_POST['total_angsuran'] ?? $_GET['total_angsuran'];



if ($jenis_produk == 'smartphone') {
    $beli = query("SELECT * FROM produkhp WHERE id = '$id'")[0];
} elseif ($jenis_produk == 'aksesoris') {
    $beli = query("SELECT * FROM aksesoris WHERE id = '$id'")[0];
} elseif ($jenis_produk == 'monitor') {
    $beli = query("SELECT * FROM monitor WHERE id = '$id'")[0];
} elseif ($jenis_produk == 'laptop') {
    $beli = query("SELECT * FROM laptop WHERE id = '$id'")[0];
}

$bundling_products_details = [
    'buds2pro' => ['name' => 'Galaxy Buds Pro 2', 'price' => 4999000],
    'softcase' => ['name' => 'Galaxy S24 Ultra Flipsuit Case', 'price' => 490000],
    'wireless_charger' => ['name' => 'Wireless Charger', 'price' => 299900],
    'screen_protector' => ['name' => 'Screen Protector', 'price' => 199900],
    'earphones' => ['name' => 'Galaxy Earphones', 'price' => 999000]
];



?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="Untree.co">
    <link rel="shortcut icon" href="favicon.png">
    <meta name="description" content="" />
    <meta name="keywords" content="bootstrap, bootstrap4" />
    <?php include 'header.php' ?>
    <title>Zero Technology - Thank You</title>
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <?php include "navbar.php" ?>
        <div class="container-fluid header bg-white p-0">
            <div class="row g-0 align-items-center flex-column-reverse flex-md-row">
                <div class="col-md-6 p-5 mt-lg-5">
                    <h1 class="display-5 animated fadeIn mb-4">Thank You for Your Order!</h1>
                    <nav aria-label="breadcrumb animated fadeIn">
                        <ol class="breadcrumb text-uppercase">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Pages</a></li>
                            <li class="breadcrumb-item text-body active" aria-current="page">Thank You</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-md-6 animated fadeIn">
                    <?php include "hero-gambar.php" ?>
                </div>
            </div>
        </div>
        <div class="untree_co-section mt-5 text-center">
            <div class="container d-flex align-items-stretch">
                <div class="row">
                    <div class="col-md-6 mb-5 mb-md-0">
                        <h2 class="h3 mb-3 text-black">Order Details</h2>
                        <div class="p-3 p-lg-5 border bg-white">
                            <h5>Product Details</h5>
                            <div class="position-relative overflow-hidden text-center m-3">
                                <a href=""><img class="img-fluid" src="dimg/<?= $beli["gambar"]; ?>" alt=""
                                        width="400px"></a>
                            </div>
                            <div class="p-4 pb-0 text-center m-3">
                                <a class="d-block h5 mb-2" href=""><?= $beli["nama"]; ?></a>
                                <h5 class="text-primary mb-3"><?= "Rp " . number_format($beli["harga"], 0, ',', '.'); ?>
                                </h5>
                                <?php if ($jenis_produk == 'monitor'): ?>
                                    <h6 class="d-block mb-2 fw-normal"><?= "Refresh Rate " . $beli["hz"]; ?></h6>
                                <?php elseif ($jenis_produk == 'laptop'): ?>
                                    <p class="d-block mb-2 fw-bold"><?= "RAM " . $beli["ram"] . " LPDDR5"; ?></p>
                                    <p class="d-block mb-2 fw-bold"><?= $beli["cpu"] . " - " . $beli["gpu"]; ?></p>
                                <?php else: ?>
                                    <p class="d-block mb-2 fw-normal"><?= $beli["warna"]; ?></p>
                                <?php endif; ?>
                                <a class="d-block p mb-2 text-dark" href=""><?= $beli["deskripsi"]; ?></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h2 class="h3 mb-3 text-black">Billing Details</h2>
                        <div class="p-3 p-lg-5 border bg-white">
                            <p><strong>First Name:</strong> <?= htmlspecialchars($c_fname); ?></p>
                            <p><strong>Last Name:</strong> <?= htmlspecialchars($c_lname); ?></p>
                            <p><strong>Company Name:</strong> <?= htmlspecialchars($c_companyname); ?></p>
                            <p><strong>Address:</strong> <?= htmlspecialchars($c_address); ?></p>
                            <p><strong>Country:</strong> <?= htmlspecialchars($c_country); ?></p>
                            <p><strong>State/Country:</strong> <?= htmlspecialchars($c_state_country); ?></p>
                            <p><strong>Postal/Zip:</strong> <?= htmlspecialchars($c_postal_zip); ?></p>
                            <p><strong>Email Address:</strong> <?= htmlspecialchars($c_email_address); ?></p>
                            <p><strong>Phone:</strong> <?= htmlspecialchars($c_phone); ?></p>
                            <p><strong>Order Notes:</strong> <?= htmlspecialchars($c_order_notes); ?></p>
                            <h5 class="mt-5">Bundling Products</h5>
                            <?php if (!empty($bundling_products) && is_array($bundling_products)): ?>
                                <ul>
                                    <?php foreach ($bundling_products as $product): ?>
                                        <?php if (isset($bundling_products_details[$product])): ?>
                                            <li><?= $bundling_products_details[$product]['name'] ?>:
                                                <?= "Rp " . number_format($bundling_products_details[$product]['price'], 0, ',', '.'); ?>
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p>No bundling products.</p>
                            <?php endif; ?>
                            <h5 class="mt-5">Payment Method</h5>
                            <p><strong><?= htmlspecialchars(ucfirst($payment_method)); ?></strong></p>
                            <td><?= "Rp " . number_format($sisaHarga, 0, ',', '.'); ?></td>
                            <p><?= "Bunga Flat / Tahun : " . "$bunga_flat%"; ?></p>
                            <p><?= "Jangka Waktu Angsuran : " . $jangkaAngsuran; ?></p>
                            <p><?= "Total Angsuran / Bulan : " . number_format($angsuranPerBulan, 0, ',', '.'); ?></p>
                            <h5 class="mt-5">Order Total</h5>
                            <p><strong><?= "Rp " . number_format($totalharga, 0, ',', '.'); ?></strong></p>
                        </div>
                    </div>
                    <div class="untree_co-section">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12 text-center pt-5">
                                    <span class="display-3 thankyou-icon text-primary">
                                        <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-cart-check mb-5"
                                            fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd"
                                                d="M11.354 5.646a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L8 8.293l2.646-2.647a.5.5 0 0 1 .708 0z" />
                                            <path fill-rule="evenodd"
                                                d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm7 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2z" />
                                        </svg>
                                    </span>
                                    <h2 class="display-3 text-black">Thank you!</h2>
                                    <p class="lead mb-5">Your order was successfully completed.</p>
                                    <p><a href="index.php" class="btn fs-5 btn-primary btn-outline-black">Back to
                                            shop</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include "footer.php" ?>
    <?php include "js_template.php" ?>
</body>

</html>