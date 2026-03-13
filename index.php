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


        <!-- Hero Start -->
        <div class="container-fluid header bg-white p-0">
            <div class="row g-0 align-items-center flex-column-reverse flex-md-row">
                <div class="col-md-6 p-5 mt-lg-5">
                    <h1 class="display-5 animated fadeIn mb-4">Find The <span class="text-primary">Perfect Gadget</span>
                        For Your Needs</h1>
                    <p class="animated fadeIn mb-4 pb-2">Discover the latest smartphones, tablets, laptops, and more.
                        Get the best deals and enjoy seamless shopping experience with us.</p>
                    <a href="" class="btn btn-primary py-3 px-5 me-3 animated fadeIn">Get Started</a>
                </div>
                <div class="col-md-6 animated fadeIn">
                    <?php include "hero-gambar.php" ?>
                </div>
            </div>
        </div>
        <!-- Hero End -->

        <!-- AJAX START -->
        <!-- Search Start -->
        <div class="container-fluid bg-primary mb-5 wow fadeIn" data-wow-delay="0.1s" style="padding: 35px;">
            <div class="container">
                <div class="row g-2">
                    <div class="col-md-10">
                        <div class="row g-2">
                            <div class="col-md-8">
                                <input type="text" class="form-control border-0 py-3" placeholder="Search Keyword"
                                    id="keyword">
                            </div>
                            <div class="col-md-4">
                                <select class="form-select border-0 py-3" id="gadget-type">
                                    <option selected>Gadget Type</option>
                                    <option value="Smartphones">Smartphones</option>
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

        <!-- Category Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                    <h1 class="mb-3">Gadget Types</h1>
                    <p>Explore our diverse range of gadgets, including smartphones, tablets, laptops, monitors, and
                        earbuds. Find the perfect device to suit your needs.</p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                        <a class="cat-item d-block bg-light text-center  p-3" href="smartphone.php">
                            <div class=" p-4">
                                <div class="icon mb-3">
                                    <img class="img-fluid" src="img/smartphone.png" alt="Icon">
                                </div>
                                <h6>Smartphones</h6>
                                <span>16 Product</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                        <a class="cat-item d-block bg-light text-center rounded p-3" href="laptop.php">
                            <div class="rounded p-4">
                                <div class="icon mb-3">
                                    <img class="img-fluid" src="img/laptop.png" alt="Icon">
                                </div>
                                <h6>Laptops</h6>
                                <span>6 Product</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                        <a class="cat-item d-block bg-light text-center rounded p-3" href="monitor.php">
                            <div class="rounded p-4">
                                <div class="icon mb-3">
                                    <img class="img-fluid" src="img/monitor.png" alt="Icon">
                                </div>
                                <h6>Monitor</h6>
                                <span>6 Product</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                        <a class="cat-item d-block bg-light text-center rounded p-3" href="accesories.php">
                            <div class="rounded p-4">
                                <div class="icon mb-3">
                                    <img class="img-fluid" src="img/aksesoris.png" alt="Icon">
                                </div>
                                <h6>Accessories</h6>
                                <span>16 Product</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Category End -->


        <!-- About Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                        <div class="about-img position-relative overflow-hidden p-5 pe-0">
                            <img class="img-fluid w-100" src="img/cover-jenis/cover-7.jpg">
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                        <h1 class="mb-4">Your #1 Source for the Latest Gadgets</h1>
                        <p class="mb-4">Explore a wide range of high-quality gadgets including smartphones, tablets,
                            laptops, monitors, and earbuds. We provide the best deals and ensure customer satisfaction
                            with every purchase.</p>
                        <p><i class="fa fa-check text-primary me-3"></i>Latest technology products</p>
                        <p><i class="fa fa-check text-primary me-3"></i>Competitive prices</p>
                        <p><i class="fa fa-check text-primary me-3"></i>Excellent customer service</p>
                        <a class="btn btn-primary py-3 px-5 mt-3" href="">Read More</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->


        <!-- Property List Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-0 gx-5 align-items-end">
                    <div class="col-lg-6">
                        <div class="text-start mx-auto mb-5 wow slideInLeft" data-wow-delay="0.1s">
                            <h1 class="mb-3">Trending Product</h1>
                            <p>Discover the latest and most popular gadgets on the market. Stay ahead with our top picks
                                and find the perfect addition to your tech collection.</p>
                        </div>
                    </div>
                    <div class="col-lg-6 text-start text-lg-end wow slideInRight" data-wow-delay="0.1s">
                        <ul class="nav nav-pills d-inline-flex justify-content-end mb-5">
                            <li class="nav-item me-2">
                                <a class="btn btn-outline-primary active" data-bs-toggle="pill"
                                    href="#tab-1">Trending</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="tab-content trending-product">
                    <div id="tab-1" class="tab-pane fade show p-0 active">
                        <div class="row g-4">
                            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="property-item rounded overflow-hidden">
                                    <div class="position-relative overflow-hidden img-container">
                                        <a href=""><img class="img-fluid img-cover"
                                                src="img/cover-jenis/cover-monitor.jpg" alt=""></a>
                                        <div
                                            class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">
                                            For Sell</div>
                                        <div
                                            class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3">
                                            TV/Monitor</div>
                                    </div>
                                    <div class="p-4 pb-0">
                                        <h5 class="text-primary mb-3">Rp 19.000.000</h5>
                                        <p class="d-block mb-2 fw-light fw-bold">The Best Gaming Monitor</p>
                                        <a class="d-block h5 mb-2" href="monitor.php">32" Odyssey OLED G8 G80SD UHD</a>
                                    </div>
                                    <div class="d-flex border-top px-4 py-2 justify-content-center ">
                                        <a class="btn btn-primary py-2 px-3 " href="monitor.php">Buy Product</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="property-item rounded overflow-hidden">
                                    <div class="position-relative overflow-hidden img-container">
                                        <a href=""><img class="img-fluid img-cover"
                                                src="img/cover-jenis/zflip-cover.jpg" alt=""></a>
                                        <div
                                            class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">
                                            For Sell</div>
                                        <div
                                            class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3">
                                            Smartphones</div>
                                    </div>
                                    <div class="p-4 pb-0">
                                        <h5 class="text-primary mb-3">Rp 24.999.000</h5>
                                        <p class="d-block mb-2 fw-normal">Galaxy Z Fold Series Limited Edition</p>
                                        <a class="d-block h5 mb-2" href="smartphone.php">Galaxy Z Fold5 Thom Browne
                                            Edition</a>
                                    </div>
                                    <div class="d-flex border-top px-4 py-2 justify-content-center ">
                                        <a class="btn btn-primary py-2 px-3 " href="smartphone.php">Buy Product</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="property-item rounded overflow-hidden ">
                                    <div class="position-relative overflow-hidden img-container">
                                        <a href=""><img class="img-fluid img-cover" src="img/cover-jenis/flip-cover.jpg"
                                                alt=""></a>
                                        <div
                                            class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">
                                            For Sell</div>
                                        <div
                                            class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3">
                                            Smartphone</div>
                                    </div>
                                    <div class="p-4 pb-0">
                                        <h5 class="text-primary mb-3">Rp 27.999.000</h5>
                                        <p class="d-block mb-2 fw-normal">New Limited Edition Maison Margiela</p>
                                        <a class="d-block h5 mb-2" href="smartphone.php">Galaxy Z Flip5 Margiela
                                            Edition</a>
                                    </div>
                                    <div class="d-flex border-top px-4 py-2 justify-content-center ">
                                        <a class="btn btn-primary py-2 px-3 " href="smartphone.php">Buy Product</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="property-item rounded overflow-hidden">
                                    <div class="position-relative overflow-hidden img-container">
                                        <a href=""><img class="img-fluid img-cover" src="img/cover-jenis/s23-cover.jpg"
                                                alt=""></a>
                                        <div
                                            class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">
                                            For Sell</div>
                                        <div
                                            class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3">
                                            Smartphone</div>
                                    </div>
                                    <div class="p-4 pb-0">
                                        <h5 class="text-primary mb-3">Rp 21.999.000</h5>
                                        <p class="d-block mb-2 fw-normal">Galaxy's ProVisual Engines is Here</p>
                                        <a class="d-block h5 mb-2" href="smartphone.php">Galaxy S23 Ultra Series</a>
                                    </div>
                                    <div class="d-flex border-top px-4 py-2 justify-content-center ">
                                        <a class="btn btn-primary py-2 px-3 " href="smartphone.php">Buy Product</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="property-item rounded overflow-hidden">
                                    <div class="position-relative overflow-hidden img-container">
                                        <a href=""><img class="img-fluid img-cover"
                                                src="img/cover-jenis/laptop-cover.jpg" alt=""></a>
                                        <div
                                            class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">
                                            For Sell</div>
                                        <div
                                            class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3">
                                            Laptop</div>
                                    </div>
                                    <div class="p-4 pb-0">
                                        <h5 class="text-primary mb-3">Rp 18.999.000</h5>
                                        <p class="d-block mb-2 fw-normal">Galaxy Book4 Series
                                            for business</p>
                                        <a class="d-block h5 mb-2" href="laptop.php">Galaxy Book4 Ultra</a>
                                    </div>
                                    <div class="d-flex border-top px-4 py-2 justify-content-center ">
                                        <a class="btn btn-primary py-2 px-3 " href="laptop.php">Buy Product</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="property-item rounded overflow-hidden">
                                    <div class="position-relative overflow-hidden img-container">
                                        <a href=""><img class="img-fluid img-cover"
                                                src="img/cover-jenis/watch6-cover.jpg" alt=""></a>
                                        <div
                                            class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">
                                            For Sell</div>
                                        <div
                                            class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3">
                                            Accessories</div>
                                    </div>
                                    <div class="p-4 pb-0">
                                        <h5 class="text-primary mb-3">Rp 6.999.000</h5>
                                        <p class="d-block mb-2 fw-normal">Customize to suit your personality</p>
                                        <a class="d-block h5 mb-2" href="accesories.php">Galaxy Watch6 Series</a>
                                    </div>
                                    <div class="d-flex border-top px-4 py-2 justify-content-center ">
                                        <a class="btn btn-primary py-2 px-3 " href="accesories.php">Buy Product</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 text-center wow fadeInUp" data-wow-delay="0.1s">
                                <a class="btn btn-primary py-3 px-5" href="smartphone.php">Browse More Product</a>
                            </div>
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
                                    <p>Eirmod sed ipsum dolor sit rebum magna erat. Tempor lorem kasd vero ipsum sit sit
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


        <!-- Team Start -->
        <?php include "team.php" ?>
        <!-- Team End -->


        <!-- Testimonial Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                    <h1 class="mb-3">Our Clients Say!</h1>
                    <p>We take pride in providing the best gadgets for our clients. Here's what they have to say
                        about our products, including smartphones, laptops, and monitors.</p>
                </div>
                <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
                    <div class="testimonial-item bg-light rounded p-3">
                        <div class="bg-white border rounded p-4">
                            <p>The smartphone I purchased from here has been outstanding. The battery life lasts all
                                day, and the camera quality is top-notch.</p>
                            <div class="d-flex align-items-center">
                                <img class="img-fluid flex-shrink-0 rounded" src="img/testimonial-1.jpg"
                                    style="width: 45px; height: 45px;">
                                <div class="ps-3">
                                    <h6 class="fw-bold mb-1">Naruto Uzumaki</h6>
                                    <small>Hokage</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-item bg-light rounded p-3">
                        <div class="bg-white border rounded p-4">
                            <p>The laptop I got from here is perfect for my gaming needs. It runs smoothly, and the
                                graphics are amazing.</p>
                            <div class="d-flex align-items-center">
                                <img class="img-fluid flex-shrink-0 rounded" src="img/testimonial-2.jpg"
                                    style="width: 45px; height: 45px;">
                                <div class="ps-3">
                                    <h6 class="fw-bold mb-1">Goku</h6>
                                    <small>Martial Artist</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-item bg-light rounded p-3">
                        <div class="bg-white border rounded p-4">
                            <p>I recently bought a monitor from here, and the display is crystal clear. It's been a
                                great addition to my workspace.</p>
                            <div class="d-flex align-items-center">
                                <img class="img-fluid flex-shrink-0 rounded" src="img/testimonial-3.jpg"
                                    style="width: 45px; height: 45px;">
                                <div class="ps-3">
                                    <h6 class="fw-bold mb-1">Luffy</h6>
                                    <small>Pirate King</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Testimonial End -->



        <!-- Footer Start -->
        <?php include "footer.php" ?>
        <!-- Footer End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <?php include "js_template.php" ?>
</body>

</html>