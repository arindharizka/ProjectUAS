<?php
require 'fungsi.php';

// ambil data dari tabel produkhp
$accessories = query("SELECT * FROM aksesoris");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Zero Technology</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <?php include "header.php" ?>
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner"
            class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar Start -->
        <?php include "navbar.php" ?>
        <!-- Navbar End -->

        <!-- Header Start -->
        <div class="container-fluid header bg-white p-0">
            <div class="row g-0 align-items-center flex-column-reverse flex-md-row">
                <div class="col-md-6 p-5 mt-lg-5">
                    <h1 class="display-5 animated fadeIn mb-4">Accessories Catalog</h1>
                    <nav aria-label="breadcrumb animated fadeIn">
                        <ol class="breadcrumb text-uppercase">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Pages</a></li>
                            <li class="breadcrumb-item text-body active" aria-current="page">Accessories</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-md-6 animated fadeIn">
                    <?php include "hero-gambar.php" ?>
                </div>
            </div>
        </div>
        <!-- Header End -->


        <!-- AJAX START -->
        <!-- Search Start -->
        <div class="container-fluid bg-primary mb-5 wow fadeIn" data-wow-delay="0.1s" style="padding: 35px;">
            <div class="container">
                <div class="row g-2">
                    <div class="col-md-10">
                        <div class="row g-2">
                            <div class="col-md-8">
                                <input type="text" class="form-control border-0 py-3" placeholder="Search Keyword"
                                    id="keywordAcc">
                            </div>
                            <div class="col-md-4">
                                <select class="form-select border-0 py-3" id="gadget-type">
                                    <option selected>Gadget Type</option>
                                    <option value="Smartphones">Accessories</option>
                                    <!-- Add more options as needed -->
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-dark border-0 w-100 py-3" id="tombol-cari">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Search End -->
        <!-- Menampilkan Ajax -->
        <div class="hasil-cari">
            <div class="container">
                <div class="row text-center my-3" id="hasilcari">

                </div>
            </div>
        </div>
        <!-- AJAX END -->


        <!-- Property List Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-0 gx-5 align-items-end">
                    <div class="col-lg-6">
                        <div class="text-start mx-auto mb-5 wow slideInLeft" data-wow-delay="0.1s">
                            <h1 class="mb-3">Accessories Collection</h1>
                            <p>Enhance your gadgets with our wide range of accessories. From earphones and phone cases
                                to smartwatches, we have everything you need to complement your devices.</p>
                        </div>
                    </div>
                </div>
                <div class="tab-content">
                    <div class="row text-center">
                        <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                            <div class="card bg-light border-0">
                                <img src="img/s series/search.jpg" class="card-img-top" alt="..." />
                                <div class="card-body">
                                    <h6 class="card-title">Circle to Search</h6>
                                    <p class="card-text mt-1 mb-4">
                                        Circle it, find it. Just like that
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                            <div class="card bg-light border-0">
                                <img src="img/s series/titanium.jpg" class="card-img-top" alt="..." />
                                <div class="card-body">
                                    <h6 class="card-title">Titanium</h6>
                                    <p class="card-text mt-1 mb-4">Armor up with titanium</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                            <div class="card bg-light border-0">
                                <img src="img/s series/camera.jpg" class="card-img-top" alt="..." />
                                <div class="card-body">
                                    <h6 class="card-title">Camera</h6>
                                    <p class="card-text mt-1 mb-1">
                                        Powerful NPU. Pro-grade camera. Now with AI
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                            <div class="card bg-light border-0">
                                <img src="img/s series/gaming.jpg" class="card-img-top" alt="..." />
                                <div class="card-body">
                                    <h6 class="card-title">Gaming</h6>
                                    <p class="card-text mt-1 mb-0">
                                        Our most hyper-realistic mobile gameplay yet
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="tab-1" class="tab-pane fade show p-0 active">
                        <div class="row g-4">
                            <?php
                            foreach ($accessories as $aksesoris): ?>
                                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="property-item rounded overflow-hidden">
                                        <div class="position-relative overflow-hidden">
                                            <a href=""><img class="img-fluid" src="dimg/<?= $aksesoris["gambar"]; ?>"
                                                    alt=""></a>
                                        </div>
                                        <div class="p-4 pb-0 text-center">
                                            <h5 class="text-primary mb-3">
                                                <?= "Rp " . number_format($aksesoris["harga"], 0, ',', '.'); ?>
                                            </h5>
                                            <p class="d-block mb-2 fw-normal"><?= $aksesoris["warna"]; ?></p>
                                            <a class="d-block h5 mb-2" href=""><?= $aksesoris["nama"]; ?></a>
                                        </div>
                                        <div class="d-flex border-top px-4 py-2 justify-content-center ">
                                            <a class="btn btn-primary py-2 px-3 "
                                                href="checkout.php?id=<?= $aksesoris["id"]; ?>&jenis_produk=aksesoris">Buy
                                                Product</a>
                                            <a href="cart_process.php?id=<?= $aksesoris["id"]; ?>&jenis_produk=aksesoris"
                                                class="btn btn-cart btn-primary mx-2 fs-5"><i
                                                    class="fa-sharp fa-solid fa-cart-shopping"></i></a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Property List End -->


        <!-- Call to Action Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="bg-light rounded p-3">
                    <div class="bg-white rounded p-4" style="border: 1px dashed rgba(0, 185, 142, .3)">
                        <div class="row g-5 align-items-center">
                            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                                <img class="img-fluid rounded w-100" src="img/call-to-action.jpg" alt="">
                            </div>
                            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                                <div class="mb-4">
                                    <h1 class="mb-3">Contact With Our Certified Agent</h1>
                                    <p>Eirmod sed ipsum dolor sit rebum magna erat. Tempor lorem kasd vero ipsum
                                        sit sit
                                        diam justo sed vero dolor duo.</p>
                                </div>
                                <a href="" class="btn btn-primary py-3 px-4 me-2"><i
                                        class="fa fa-phone-alt me-2"></i>Make A
                                    Call</a>
                                <a href="" class="btn btn-dark py-3 px-4"><i class="fa fa-calendar-alt me-2"></i>Get
                                    Appoinment</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Call to Action End -->


        <!-- Footer Start -->
        <?php include "footer.php" ?>
        <!-- Footer End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>