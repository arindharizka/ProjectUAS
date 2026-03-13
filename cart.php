<?php

include "fungsi.php"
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

    <!-- Bootstrap CSS -->
    <?php include "header.php" ?>
    <title>Zero Technology</title>
</head>

<body>
    <div class="container-xxl bg-white p-0">

        <!-- Start Header/Navigation -->
        <?php include "navbar.php" ?>
        <!-- End Header/Navigation -->



        <!-- Start Hero Section -->
        <div class="container-fluid header bg-white p-0">
            <div class="row g-0 align-items-center flex-column-reverse flex-md-row">
                <div class="col-md-6 p-5 mt-lg-5">
                    <h1 class="display-5 animated fadeIn mb-4">Cart</h1>
                    <nav aria-label="breadcrumb animated fadeIn">
                        <ol class="breadcrumb text-uppercase">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Pages</a></li>
                            <li class="breadcrumb-item text-body active" aria-current="page">Cart</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-md-6 animated fadeIn">
                    <img class="img-fluid" src="img/cover-jenis/thom-cover.jpg" alt="">
                </div>
            </div>
            <!-- End Hero Section -->



            <div class="untree_co-section before-footer-section">
                <div class="container">
                    <div class="row mb-3">
                        <form class="col-md-12" method="post">
                            <div class="site-blocks-table">
                                <table class="table">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="product-thumbnail">Image</th>
                                            <th class="product-name">Product</th>
                                            <th class="product-price">Price</th>
                                            <th class="product-quantity">Quantity</th>
                                            <th class="product-total">Total</th>
                                            <th class="product-remove">Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $total = 0;
                                        foreach ($_SESSION["cart"] as $cart => $keranjang):
                                            $subtotal = $keranjang['harga'];
                                            $total += $subtotal;
                                            ?>
                                            <tr>
                                                <td class="product-thumbnail">
                                                    <img src="dimg/<?= $keranjang["gambar"]; ?>" alt="Image"
                                                        class="img-fluid mx-auto d-block" width="200px">
                                                </td>
                                                <td class="product-name text-center align-middle">
                                                    <h2 class="h5 text-black"><?= $keranjang["nama"]; ?></h2>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <?= "Rp " . number_format($keranjang["harga"], 0, ',', '.'); ?>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <h6 class="fw-normal">1</h6>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <?= "Rp " . number_format($keranjang["harga"], 0, ',', '.'); ?>
                                                </td>
                                                <td class="text-center align-middle"><a
                                                        href="hapus_cart.php?id=<?= $cart ?>"
                                                        class="btn btn-black btn-sm">X</a></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="row mb-5">
                                <div class="col-md-6">
                                    <a href="index.php" class="btn btn-primary ms-5">Continue Shopping</a>
                                </div>
                            </div>
                            <div class="row ms-4">
                                <div class="col-md-12">
                                    <label class="text-black h4" for="coupon">Coupon</label>
                                    <p>Enter your coupon code if you have one.</p>
                                </div>
                                <div class="col-md-8 mb-3 mb-md-0">
                                    <input type="text" class="form-control py-3" id="coupon" placeholder="Coupon Code">
                                </div>
                                <div class="col-md-4">
                                    <button class="btn btn-black">Apply Coupon</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 pl-5 mb-4">
                            <div class="row justify-content-end">
                                <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-12 text-right border-bottom mb-5">
                                            <h3 class="text-black h4 text-uppercase">Cart Totals</h3>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <span class="text-black">Subtotal</span>
                                        </div>
                                        <div class="col-md-6 text-right">
                                            <strong
                                                class="text-black"><?= "Rp " . number_format($total, 0, ',', '.'); ?></strong>
                                        </div>
                                    </div>
                                    <div class="row mb-5">
                                        <div class="col-md-6">
                                            <span class="text-black">Total</span>
                                        </div>
                                        <div class="col-md-6 text-right">
                                            <strong
                                                class="text-black"><?= "Rp " . number_format($total, 0, ',', '.'); ?></strong>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <a href="404.php" class="btn btn-primary">Checkout Product</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Start Footer Section -->
        <?php include "footer.php" ?>
        <!-- End Footer Section -->
    </div>
    <?php include "js_template.php" ?>
</body>

</html>