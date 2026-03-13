<?php

require 'fungsi.php';

$id = $_GET["id"];
$jenis_produk = $_GET['jenis_produk'];


if ($jenis_produk == 'smartphone') {
    if (hapus($id) == true) {
        echo "
        <script> 
        alert('Data berhasil dihapus!');
        document.location.href = 'admin.php';
        </script>
        ";
    } else {
        echo "
        <script> 
        alert('Data gagal dihapus!');
        document.location.href = 'admin.php';
        </script>
        ";
    }
} elseif ($jenis_produk == 'aksesoris') {
    if (hapusacc($id) == true) {
        echo "
        <script> 
        alert('Data berhasil dihapus!');
        document.location.href = 'admin.php';
        </script>
        ";
    } else {
        echo "
        <script> 
        alert('Data gagal dihapus!');
        document.location.href = 'admin.php';
        </script>
        ";
    }
} elseif ($jenis_produk == 'monitor') {
    if (hapusmonitor($id) == true) {
        echo "
        <script> 
        alert('Data berhasil dihapus!');
        document.location.href = 'admin.php';
        </script>
        ";
    } else {
        echo "
        <script> 
        alert('Data gagal dihapus!');
        document.location.href = 'admin.php';
        </script>
        ";
    }
} elseif ($jenis_produk == 'laptop') {
    if (hapuslaptop($id) == true) {
        echo "
        <script> 
        alert('Data berhasil dihapus!');
        document.location.href = 'admin.php';
        </script>
        ";
    } else {
        echo "
        <script> 
        alert('Data gagal dihapus!');
        document.location.href = 'admin.php';
        </script>
        ";
    }
}


?>