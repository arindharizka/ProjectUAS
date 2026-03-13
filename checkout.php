<?php
require 'fungsi.php';

$id = $_GET["id"];
$jenis_produk = $_GET['jenis_produk'];

if ($jenis_produk == 'smartphone') {
    $beli = query("SELECT * FROM produkhp WHERE id = '$id'")[0];
} elseif ($jenis_produk == 'aksesoris') {
    $beli = query("SELECT * FROM aksesoris WHERE id = '$id'")[0];
} elseif ($jenis_produk == 'monitor') {
    $beli = query("SELECT * FROM monitor WHERE id = '$id'")[0];
} elseif ($jenis_produk == 'laptop') {
    $beli = query("SELECT * FROM laptop WHERE id = '$id'")[0];
}

$totalharga = $beli["harga"];
$bundling_products = [
    'buds2pro' => ['name' => 'Galaxy Buds Pro 2', 'price' => 4999000],
    'softcase' => ['name' => 'Galaxy S24 Ultra Flipsuit Case', 'price' => 490000],
    'wireless_charger' => ['name' => 'Wireless Charger', 'price' => 299900],
    'screen_protector' => ['name' => 'Screen Protector', 'price' => 199900],
    'earphones' => ['name' => 'Galaxy Earphones', 'price' => 999000]
];

if (isset($_POST['tambah'])) {
    $selected_products = $_POST['bundling_products'] ?? [];
    foreach ($selected_products as $product) {
        $totalharga += $bundling_products[$product]['price'];
    }
    $totalharga *= 0.95; // Apply 5% discount
}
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
    <title>Zero Technology</title>
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <?php include "navbar.php" ?>
        <div class="container-fluid header bg-white p-0">
            <div class="row g-0 align-items-center flex-column-reverse flex-md-row">
                <div class="col-md-6 p-5 mt-lg-5">
                    <h1 class="display-5 animated fadeIn mb-4">Checkout</h1>
                    <nav aria-label="breadcrumb animated fadeIn">
                        <ol class="breadcrumb text-uppercase">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Pages</a></li>
                            <li class="breadcrumb-item text-body active" aria-current="page">Checkout</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-md-6 animated fadeIn">
                    <?php include "hero-gambar.php" ?>
                </div>
            </div>
        </div>
        <div class="untree_co-section">
            <div class="container">
                <div class="row">
                    <form action="process_payment.php" method="POST" class="d-flex">
                        <div class="col-md-6 mb-5 mb-md-0 mx-2">
                            <h2 class="h3 mb-3 text-black">Billing Details</h2>
                            <div class="p-3 p-lg-5 border bg-white">
                                <div class="form-group">
                                    <label for="c_country" class="text-black">Country <span
                                            class="text-danger">*</span></label>
                                    <select id="c_country" name="c_country" class="form-control">
                                        <option value="Indonesia">Indonesia</option>
                                        <option value="Bangladesh">Bangladesh</option>
                                        <option value="Algeria">Algeria</option>
                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Albania">Albania</option>
                                        <option value="Bahrain">Bahrain</option>
                                        <option value="Colombia">Colombia</option>
                                        <option value="Dominican Republic">Dominican Republic</option>
                                    </select>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label for="c_fname" class="text-black">First Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="c_fname" name="c_fname" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="c_lname" class="text-black">Last Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="c_lname" name="c_lname" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <label for="c_companyname" class="text-black">Company Name </label>
                                        <input type="text" class="form-control" id="c_companyname" name="c_companyname">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <label for="c_address" class="text-black">Address <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="c_address" name="c_address"
                                            placeholder="Street address" required>
                                    </div>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="c_address2"
                                        placeholder="Apartment, suite, unit etc. (optional)">
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label for="c_state_country" class="text-black">State / Country <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="c_state_country"
                                            name="c_state_country" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="c_postal_zip" class="text-black">Postal / Zip <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="c_postal_zip" name="c_postal_zip"
                                            required>
                                    </div>
                                </div>
                                <div class="form-group row mb-5">
                                    <div class="col-md-6">
                                        <label for="c_email_address" class="text-black">Email Address <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="c_email_address"
                                            name="c_email_address" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="c_phone" class="text-black">Phone <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="c_phone" name="c_phone"
                                            placeholder="Phone Number" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="c_order_notes" class="text-black">Order Notes</label>
                                    <textarea name="c_order_notes" id="c_order_notes" cols="30" rows="5"
                                        class="form-control" placeholder="Write your notes here..."></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="payment_method" class="text-black">Payment Method <span
                                            class="text-danger">*</span></label>
                                    <select id="payment_method" name="payment_method" class="form-control" required>
                                        <option value="transfer">Transfer</option>
                                        <option value="kredit">Credit</option>
                                    </select>
                                </div>
                                <input type="hidden" name="id" value="<?= $id ?>">
                                <input type="hidden" name="jenis_produk" value="<?= $jenis_produk ?>">
                                <input type="hidden" name="totalharga" value="<?= $totalharga ?>">
                            </div>
                        </div>
                        <div class="col-md-6 mt-5">
                            <div class="col-lg-12 col-md-12 wow fadeInUp bg-white d-flex justify-content-center"
                                data-wow-delay="0.1s">
                                <div class="property-item rounded overflow-hidden">
                                    <div class="position-relative overflow-hidden text-center m-3">
                                        <h5>Detail Produk</h5>
                                        <a href=""><img class="img-fluid" src="dimg/<?= $beli["gambar"]; ?>" alt=""
                                                width="400px"></a>
                                    </div>
                                    <div class="p-4 pb-0 text-center m-3">
                                        <a class="d-block h5 mb-2" href=""><?= $beli["nama"]; ?></a>
                                        <h5 class="text-primary mb-3">
                                            <?= "Rp " . number_format($beli["harga"], 0, ',', '.'); ?>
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
                            <div class="row my-3">
                                <div class="col-md-12">
                                    <h2 class="h3 mb-3 text-black">Your Order</h2>
                                    <div class="p-3 p-lg-5 border bg-white">
                                        <table class="table site-block-order-table mb-2">
                                            <thead>
                                                <th>Bundling Product</th>
                                                <th>Total</th>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($bundling_products as $key => $product): ?>
                                                    <tr>
                                                        <td>
                                                            <input type="checkbox" name="bundling_products[]"
                                                                value="<?= $key ?>" <?= isset($_POST['bundling_products']) && in_array($key, $_POST['bundling_products']) ? 'checked' : '' ?>>
                                                            <?= $product['name'] ?>
                                                        </td>
                                                        <td><?= "Rp " . number_format($product['price'], 0, ',', '.'); ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                <tr>
                                                    <td class="text-black font-weight-bold"><strong>Order Total</strong>
                                                    </td>
                                                    <td class="text-black font-weight-bold">
                                                        <strong><?= "Rp " . number_format($totalharga, 0, ',', '.'); ?></strong>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="row">
                                                            <p class="text-danger fw-medium">*Discount 5% total dengan
                                                                bundling item!</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary px-3">Buy Product</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php include "footer.php" ?>
    </div>
    <?php include "js_template.php" ?>
</body>

</html>