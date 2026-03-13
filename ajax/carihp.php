<?php
include '../fungsi.php';
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

$produkHp = query("SELECT * FROM produkhp WHERE nama LIKE '%$keyword%' OR warna LIKE '%$keyword%' OR harga LIKE '%$keyword%'");

foreach ($produkHp as $produk): ?>
    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="property-item rounded overflow-hidden">
            <div class="position-relative overflow-hidden">
                <a href=""><img class="img-fluid" src="dimg/<?= $produk["gambar"]; ?>" alt=""></a>
            </div>
            <div class="p-4 pb-0 text-center">
                <h5 class="text-primary mb-3">
                    <?= "Rp " . number_format($produk["harga"], 0, ',', '.'); ?>
                </h5>
                <p class="d-block mb-2 fw-normal"><?= $produk["warna"]; ?></p>
                <a class="d-block h5 mb-2" href=""><?= $produk["nama"]; ?></a>
            </div>
            <div class="d-flex border-top px-4 py-2 justify-content-center ">
                <a class="btn btn-primary py-2 px-3 "
                    href="checkout.php?id=<?= $produk["id"]; ?>&jenis_produk=smartphone">Buy
                    Product</a>
                <a href="cart_process.php?id=<?= $produk["id"]; ?>&jenis_produk=smartphone"
                    class="btn btn-cart btn-primary mx-2 fs-5"><i class="fa-sharp fa-solid fa-cart-shopping"></i></a>
            </div>
        </div>
    </div>
<?php endforeach; ?>