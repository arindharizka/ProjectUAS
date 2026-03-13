<?php
include 'fungsi.php';
$id = $_GET['id'];
$jenis_produk = $_GET['jenis_produk'];

if ($jenis_produk == 'smartphone') {
    $cart = query("SELECT * FROM produkhp WHERE id = '$id'")[0];
    $_SESSION["cart"][$id] = [
        'merk' => $cart['merk'],
        'nama' => $cart['nama'],
        'tipe' => $cart['tipe'],
        'warna' => $cart['warna'],
        'ram' => $cart['ram'],
        'rom' => $cart['rom'],
        'harga' => $cart['harga'],
        'gambar' => $cart['gambar'],
        'deskripsi' => $cart['deskripsi'],
        'jumlah' => '1'
    ];
} elseif ($jenis_produk == 'aksesoris') {
    $cart = query("SELECT * FROM aksesoris WHERE id = '$id'")[0];
    $_SESSION["cart"][$id] = [
        'nama' => $cart['nama'],
        'jenis' => $cart['jenis'],
        'warna' => $cart['warna'],
        'harga' => $cart['harga'],
        'gambar' => $cart['gambar'],
        'deskripsi' => $cart['desc'],
        'jumlah' => '1'
    ];
} elseif ($jenis_produk == 'monitor') {
    $cart = query("SELECT * FROM monitor WHERE id = '$id'")[0];
    $_SESSION["cart"][$id] = [
        'nama' => $cart['nama'],
        'merk' => $cart['merk'],
        'hz' => $cart['hz'],
        'harga' => $cart['harga'],
        'gambar' => $cart['gambar'],
        'deskripsi' => $cart['desc'],
        'jumlah' => '1'
    ];
} elseif ($jenis_produk == 'laptop') {
    $cart = query("SELECT * FROM laptop WHERE id = '$id'")[0];
    $_SESSION["cart"][$id] = [
        'merk' => $cart['merk'],
        'nama' => $cart['nama'],
        'ram' => $cart['ram'],
        'cpu' => $cart['cpu'],
        'gpu' => $cart['gpu'],
        'harga' => $cart['harga'],
        'gambar' => $cart['gambar'],
        'deskripsi' => $cart['desc'],
        'jumlah' => '1'
    ];
}


header("Location: cart.php");
?>