(function ($) {
  "use strict";

  // Spinner
  var spinner = function () {
    setTimeout(function () {
      if ($("#spinner").length > 0) {
        $("#spinner").removeClass("show");
      }
    }, 1);
  };
  spinner();

  // Initiate the wowjs
  new WOW().init();

  // Sticky Navbar
  $(window).scroll(function () {
    if ($(this).scrollTop() > 45) {
      $(".nav-bar").addClass("sticky-top");
    } else {
      $(".nav-bar").removeClass("sticky-top");
    }
  });

  // Back to top button
  $(window).scroll(function () {
    if ($(this).scrollTop() > 300) {
      $(".back-to-top").fadeIn("slow");
    } else {
      $(".back-to-top").fadeOut("slow");
    }
  });
  $(".back-to-top").click(function () {
    $("html, body").animate({ scrollTop: 0 }, 1500, "easeInOutExpo");
    return false;
  });

  // Header carousel
  $(".header-carousel").owlCarousel({
    autoplay: true,
    smartSpeed: 1500,
    items: 1,
    dots: true,
    loop: true,
    nav: true,
    navText: [
      '<i class="bi bi-chevron-left"></i>',
      '<i class="bi bi-chevron-right"></i>',
    ],
  });

  // Testimonials carousel
  $(".testimonial-carousel").owlCarousel({
    autoplay: true,
    smartSpeed: 1000,
    margin: 24,
    dots: false,
    loop: true,
    nav: true,
    navText: [
      '<i class="bi bi-arrow-left"></i>',
      '<i class="bi bi-arrow-right"></i>',
    ],
    responsive: {
      0: {
        items: 1,
      },
      992: {
        items: 2,
      },
    },
  });
})(jQuery);

// Ajax
var keyword = document.getElementById("keyword");
var keywordMonitor = document.getElementById("keywordMonitor");
var keywordLaptop = document.getElementById("keywordLaptop");
var keywordAcc = document.getElementById("keywordAcc");
var tombolCari = document.getElementById("tombol-cari");
var hasilCari = document.getElementById("hasilcari");

if (keywordMonitor) {
  keywordMonitor.addEventListener("keyup", function () {
    // Buat object ajax
    var xhr = new XMLHttpRequest();

    // Cek kesiapan ajax
    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        hasilCari.innerHTML = xhr.responseText;
      }
    };

    // Eksekusi ajax
    xhr.open(
      "GET",
      "ajax/carimonitor.php?keyword=" + keywordMonitor.value,
      true
    );
    xhr.send();
  });
} else if (keyword) {
  keyword.addEventListener("keyup", function () {
    // Buat object ajax
    var xhr = new XMLHttpRequest();

    // Cek kesiapan ajax
    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        hasilCari.innerHTML = xhr.responseText;
      }
    };

    // Eksekusi ajax
    xhr.open("GET", "ajax/carihp.php?keyword=" + keyword.value, true);
    xhr.send();
  });
} else if (keywordLaptop) {
  keywordLaptop.addEventListener("keyup", function () {
    // Buat object ajax
    var xhr = new XMLHttpRequest();

    // Cek kesiapan ajax
    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        hasilCari.innerHTML = xhr.responseText;
      }
    };

    // Eksekusi ajax
    xhr.open("GET", "ajax/carilaptop.php?keyword=" + keywordLaptop.value, true);
    xhr.send();
  });
} else if (keywordAcc) {
  keywordAcc.addEventListener("keyup", function () {
    // Buat object ajax
    var xhr = new XMLHttpRequest();

    // Cek kesiapan ajax
    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        hasilCari.innerHTML = xhr.responseText;
      }
    };

    // Eksekusi ajax
    xhr.open("GET", "ajax/cariacc.php?keyword=" + keywordAcc.value, true);
    xhr.send();
  });
}
