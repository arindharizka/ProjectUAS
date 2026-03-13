<?php
//  Session Start
session_start();
// fungsi koneksi php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'zero-gadget';

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {  // cek koneksi ke database
    die('Tidak bisa konek ke database');
}

function query($query)
{
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    while ($row = mysqli_fetch_array($result)) {
        $rows[] = $row; // row untuk menyimpan data
    }
    return $rows;
}

// Fungsi Upload Gambar HP
function upload()
{
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // cek apakah tidak ada gambar yang diupload
    if ($error === 4) {
        echo "<script>
                alert('Pilih gambar terlebih dahulu');
            </script>";
        return false;
    }

    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>
                alert('Yang anda upload bukan gambar');
            </script>";
        return false;
    }

    // cek jika ukurannya terlalu besar
    if ($ukuranFile > 10000000) {
        echo "<script>
                alert('Ukuran gambar terlalu besar');
            </script>";
        return false;
    }

    // lolos pengecekan, gambar siap diupload
    // generate nama gambar baru
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    move_uploaded_file($tmpName, 'dimg/' . $namaFileBaru);

    return $namaFileBaru;
}



// Fungsi tambah data HP
function tambah($data)
{
    global $koneksi;
    $sukses = false;
    $merk = htmlspecialchars($data["merk"]);
    $nama = htmlspecialchars($data["nama"]);
    $tipe = htmlspecialchars($data["tipe"]);
    $warna = htmlspecialchars($data["warna"]);
    $ram = htmlspecialchars($data["ram"]);
    $rom = htmlspecialchars($data["rom"]);
    $harga = htmlspecialchars($data["harga"]);
    $gambar = upload();
    $deskripsi = htmlspecialchars($data["desc"]);



    $query = "INSERT INTO produkhp VALUES ('', '$merk', '$nama', '$tipe', '$warna', '$ram', '$rom','$harga', '$gambar', '$deskripsi')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        return $sukses = true;
    } else {
        return $sukses = false;
    }
}


// Fungsi tambah data Acc
function tambahacc($data)
{
    global $koneksi;
    $sukses = false;
    $nama = htmlspecialchars($data["nama"]);
    $jenis = htmlspecialchars($data["id_jenis"]);
    $warna = htmlspecialchars($data["warna"]);
    $garansi = htmlspecialchars($data['garansi']);
    $waterResistance = isset($data['water_resistance']) ? 'Tahan air' : 'Tidak';
    $harga = htmlspecialchars($data["harga"]);
    $gambar = upload();
    $deskripsi = htmlspecialchars($data["desc"]);



    $query = "INSERT INTO aksesoris VALUES ('',  '$nama', '$jenis', '$warna', '$garansi', '$waterResistance', '$harga', '$gambar', '$deskripsi')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        return $sukses = true;
    } else {
        return $sukses = false;
    }
}

function tambah_monitor($data)
{
    global $koneksi;
    $sukses = false;
    $nama = htmlspecialchars($data["nama"]);
    $merk = htmlspecialchars($data["merk"]);
    $hz = htmlspecialchars($data["hz"]);
    $harga = htmlspecialchars($data["harga"]);
    $gambar = upload();
    $deskripsi = htmlspecialchars($data["desc"]);



    $query = "INSERT INTO monitor VALUES ('',  '$nama', '$merk', '$hz', '$harga', '$gambar', '$deskripsi')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        return $sukses = true;
    } else {
        return $sukses = false;
    }
}

function tambah_laptop($data)
{
    global $koneksi;
    $sukses = false;
    $nama = htmlspecialchars($data["nama"]);
    $merk = htmlspecialchars($data["merk"]);
    $cpu = htmlspecialchars($data["cpu"]);
    $gpu = htmlspecialchars($data["gpu"]);
    $ram = htmlspecialchars($data["ram"]);
    $harga = htmlspecialchars($data["harga"]);
    $gambar = upload();
    $deskripsi = htmlspecialchars($data["desc"]);



    $query = "INSERT INTO laptop VALUES ('',  '$nama', '$merk', '$cpu', '$gpu', '$ram' , '$harga', '$gambar','$deskripsi')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        return $sukses = true;
    } else {
        return $sukses = false;
    }
}




//Fungsi hapus data HP
function hapus($id)
{
    global $koneksi;
    $query = "DELETE FROM produkhp where id = $id";
    $sukses = mysqli_query($koneksi, $query);
    return $sukses;
}


//Fungsi hapus data acc
function hapusacc($id)
{
    global $koneksi;
    $query = "DELETE FROM aksesoris where id = $id";
    $sukses = mysqli_query($koneksi, $query);
    return $sukses;
}

function hapusmonitor($id)
{
    global $koneksi;
    $query = "DELETE FROM monitor where id = $id";
    $sukses = mysqli_query($koneksi, $query);
    return $sukses;
}

function hapuslaptop($id)
{
    global $koneksi;
    $query = "DELETE FROM laptop where id = $id";
    $sukses = mysqli_query($koneksi, $query);
    return $sukses;
}


function edithp($data)
{
    global $koneksi;
    $id = $data['id'];
    $merk = htmlspecialchars($data['merk']);
    $nama = htmlspecialchars($data['nama']);
    $tipe = htmlspecialchars($data['tipe']);
    $warna = htmlspecialchars($data['warna']);
    $ram = htmlspecialchars($data['ram']);
    $rom = htmlspecialchars($data['rom']);
    $harga = htmlspecialchars($data['harga']);
    $gambarLama = htmlspecialchars($data['gambarLama']);// Pastikan fungsi upload() berjalan dengan benar
    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = upload();
    }
    $deskripsi = htmlspecialchars($data['desc']);

    $query = "UPDATE produkhp SET merk = '$merk', nama = '$nama', tipe = '$tipe', warna = '$warna', ram = '$ram', rom = '$rom', harga = '$harga', gambar = '$gambar', deskripsi = '$deskripsi' WHERE id = $id";
    $result = mysqli_query($koneksi, $query);
    return $result;
}

function editacc($data)
{
    global $koneksi;
    $id = $data['id'];
    $nama = htmlspecialchars($data['nama']);
    $jenis = htmlspecialchars($data['id_jenis']);
    $warna = htmlspecialchars($data['warna']);
    $garansi = htmlspecialchars($data['garansi']);
    $waterResistance = isset($data['water_resistance']) ? 'Tahan air' : 'Tidak';
    $harga = htmlspecialchars($data['harga']);
    $gambarLama = htmlspecialchars($data['gambarLama']);// Pastikan fungsi upload() berjalan dengan benar
    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = upload();
    }
    $deskripsi = htmlspecialchars($data['desc']);

    $query = "UPDATE aksesoris SET  nama = '$nama', id_jenis = '$jenis', warna = '$warna', garansi = '$garansi', water_resistance = '$waterResistance', harga = '$harga', gambar = '$gambar', deskripsi = '$deskripsi' WHERE id = $id";
    $result = mysqli_query($koneksi, $query);
    return $result;
}


function registrasi($data)
{
    global $koneksi;
    $username = strtolower(stripslashes($data["username"]));
    $password = mysqli_real_escape_string($koneksi, $data["password"]);
    $password2 = mysqli_real_escape_string($koneksi, $data["password2"]);

    // cek username sudah ada atau belum
    $result = mysqli_query($koneksi, "SELECT username FROM user WHERE username = '$username'");
    if (mysqli_fetch_assoc($result)) {
        echo "<script>
        alert('Username sudah terdaftar');
        </script>";
        return false;
    }

    // cek konfirmasi password
    if ($password !== $password2) {
        echo "<script>
        alert('Konfirmasi password tidak sesuai');
        </script>";
        return false;
    }

    $password = password_hash($password, PASSWORD_DEFAULT);
    // tambahkan user baru ke database
    mysqli_query($koneksi, "INSERT INTO user VALUES('', '$username', '$password')");

    return mysqli_affected_rows($koneksi);
}

// FUNCTION LOGIN
function login($data)
{
    global $koneksi;
    $username = strtolower($data["username"]);
    $password = $data["password"];

    $result = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Cek apakah password di-hash
        if (password_get_info($row["password"])['algoName'] !== 'unknown') {
            // Password di-hash, gunakan password_verify
            if (password_verify($password, $row["password"])) {
                $_SESSION["login"] = true;
                $_SESSION["user_id"] = $row["id"];
                $_SESSION["last_activity"] = time();

                // Set cookie untuk timeout
                setcookie("last_activity", time(), time() + (5 * 60), "/");
                return true;
            }
        } else {
            // Password tidak di-hash, bandingkan langsung
            if ($password === $row["password"]) {
                $_SESSION["login"] = true;
                $_SESSION["user_id"] = $row["id"];

                // Update password ke versi yang di-hash
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                mysqli_query($koneksi, "UPDATE user SET password = '$hashed_password' WHERE id = " . $row["id"]);

                $_SESSION["last_activity"] = time();

                // Set cookie untuk timeout
                setcookie("last_activity", time(), time() + (5 * 60), "/");

                return true;
            }
        }
    }

    return false;
}

function check_session_timeout()
{
    $timeout = 1 * 60; // 5 menit dalam detik

    if (isset($_SESSION['last_activity']) && isset($_COOKIE['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > $timeout || time() - $_COOKIE['last_activity'] > $timeout) {
            // Logout jika timeout tercapai
            session_unset();
            session_destroy();
            setcookie("last_activity", "", time() - 3600, "/");
            header("Location: login.php");
            exit();
        }
    }

    // Update waktu aktivitas terakhir
    $_SESSION['last_activity'] = time();
    setcookie("last_activity", time(), time() + $timeout, "/");
}