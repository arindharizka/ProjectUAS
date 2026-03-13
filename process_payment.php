<?php
$id = $_POST["id"];
$jenis_produk = $_POST['jenis_produk'];
$totalharga = $_POST['totalharga'];
$payment_method = $_POST['payment_method'];

// Gather other form data
$c_country = $_POST['c_country'];
$c_fname = $_POST['c_fname'];
$c_lname = $_POST['c_lname'];
$c_companyname = $_POST['c_companyname'];
$c_address = $_POST['c_address'];
$c_state_country = $_POST['c_state_country'];
$c_postal_zip = $_POST['c_postal_zip'];
$c_email_address = $_POST['c_email_address'];
$c_phone = $_POST['c_phone'];
$c_order_notes = $_POST['c_order_notes'];
$selected_products = $_POST['bundling_products'] ?? [];

// Serialize bundling products to pass as GET parameter
$bundling_products = implode(',', $selected_products);

if ($payment_method == 'transfer') {
    header("Location: thanks.php?id=$id&jenis_produk=$jenis_produk&totalharga=$totalharga&payment_method=$payment_method&bundling_products=$bundling_products&c_country=$c_country&c_fname=$c_fname&c_lname=$c_lname&c_companyname=$c_companyname&c_address=$c_address&c_state_country=$c_state_country&c_postal_zip=$c_postal_zip&c_email_address=$c_email_address&c_phone=$c_phone&c_order_notes=$c_order_notes");
    exit();
} else {
    header("Location: kredit.php?id=$id&totalharga=$totalharga&jenis_produk=$jenis_produk&bundling_products=$bundling_products&c_country=$c_country&c_fname=$c_fname&c_lname=$c_lname&c_companyname=$c_companyname&c_address=$c_address&c_state_country=$c_state_country&c_postal_zip=$c_postal_zip&c_email_address=$c_email_address&c_phone=$c_phone&c_order_notes=$c_order_notes");
    exit();
}
?>