<?php

require 'fungsi.php';

// Jika user sudah login, redirect ke halaman utama
if (isset($_SESSION["login"])) {
    header("Location: index.php");
    exit;
}

$sukses = "";
$error = "";

if (isset($_POST["login"])) {
    if (login($_POST)) {
        header("Location: admin.php");
        exit;
    } else {
        $error = "Username atau password salah";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #00b98e;
            --secondary: #ff6922;
            --light: #effdf5;
            --dark: #0e2e50;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: var(--light);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .container {
            width: 400px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .header {
            padding: 30px 20px;
            background: var(--primary);
            color: white;
            text-align: center;
        }

        .header h2 {
            margin: 0;
            font-weight: 600;
        }

        .form-wrap {
            padding: 20px;
        }

        .form-wrap h3 {
            margin-bottom: 20px;
            font-weight: 400;
            color: var(--dark);
        }

        .form-group {
            position: relative;
            margin-bottom: 30px;
        }

        .form-group input {
            width: 100%;
            padding: 10px 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: var(--primary);
        }

        .form-group label {
            position: absolute;
            top: 50%;
            left: 20px;
            transform: translateY(-50%);
            background: white;
            padding: 0 5px;
            color: #999;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus+label,
        .form-group input:not(:placeholder-shown)+label {
            top: 0;
            left: 15px;
            color: var(--primary);
            font-size: 12px;
        }

        .form-group .checkbox-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .form-group .checkbox-wrap input {
            margin-right: 10px;
        }

        .form-group .checkbox-wrap a {
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
        }

        .form-group .btn {
            width: 100%;
            padding: 10px 20px;
            background: var(--primary);
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .form-group .btn:hover {
            background: var(--dark);
        }

        .text-wrap {
            padding: 20px;
            text-align: center;
            color: var(--dark);
        }

        .text-wrap p {
            margin: 10px 0;
        }

        .text-wrap .btn {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            transition: all 0.3s ease;
        }

        .text-wrap .btn:hover {
            background: var(--primary);
            color: white;
        }

        @keyframes slideIn {
            from {
                transform: translateY(50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .container {
            animation: slideIn 0.5s ease-out;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>Login</h2>
        </div>
        <div class="form-wrap">
            <h3>Welcome Back</h3>
            <form action="" class="signin-form" method="post">
                <div class="form-group">
                    <input type="text" id="username" name="username" required>
                    <label for="username">Username</label>
                </div>
                <div class="form-group">
                    <input type="password" id="password" name="password" required>
                    <label for="password">Password</label>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn" name="login">Sign In</button>
                </div>
                <?php
                if ($sukses) {
                    echo "<div class='alert alert-success mt-3'>$sukses</div>";
                } else if ($error) {
                    echo "<div class='alert alert-danger mt-3'>$error</div>";
                }
                ?>
            </form>
        </div>
        <div class="text-wrap">
            <p>Don't have an account?</p>
            <a href="register.php" class="btn">Register</a>
        </div>
    </div>
</body>

<?php
include "js_template.php"
    ?>

</html>