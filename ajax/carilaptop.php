<?php
include '../fungsi.php';
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

$produkLaptop = query("SELECT * FROM laptop WHERE nama LIKE '%$keyword%' OR cpu LIKE '%$keyword%' OR harga LIKE '%$keyword%' OR gpu LIKE '%$keyword%' OR ram LIKE '%$keyword%'");

foreach ($produkLaptop as $laptop): ?>
    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="property-item rounded overflow-hidden">
            <div class="position-relative overflow-hidden">
                <a href=""><img class="img-fluid" src="dimg/<?= $laptop["gambar"]; ?>" alt=""></a>
            </div>
            <div class="p-4 pb-0 text-center">
                <h5 class="text-primary mb-3">
                    <?= "Rp " . number_format($laptop["harga"], 0, ',', '.'); ?>
                </h5>
                <p class="d-block mb-2 fw-normal">
                    <?= $laptop["cpu"] . " - " . $laptop["gpu"]; ?>
                </p>
                <a class="d-block h5 mb-2" href=""><?= $laptop["nama"]; ?></a>
            </div>
            <div class="d-flex border-top px-4 py-2 justify-content-center ">
                <a class="btn btn-primary py-2 px-3 " href="checkout.php?id=<?= $laptop["id"]; ?>&jenis_produk=laptop">Buy
                    Product</a>
                <a href="cart_process.php?id=<?= $laptop["id"]; ?>&jenis_produk=laptop"
                    class="btn btn-cart btn-primary mx-2 fs-5"><i class="fa-sharp fa-solid fa-cart-shopping"></i></a>
            </div>
        </div>
    </div>
<?php endforeach; ?>