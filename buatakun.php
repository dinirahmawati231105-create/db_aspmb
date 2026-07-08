<?php 
//panggil file fungsi.php
require "fungsi.php";

if(isset($_POST['buatakun'])){


    if(buatAkun($_POST) > 0){
        echo "<script>
                alert('Berhasil!!! username didaftarkan')
                document.location.href = 'login.php';
            </script>";
    }else if(buatAkun($_POST) == -1){
        echo "<script>
                alert('Gagal!!! username sudah terdaftar')
            </script>";
    }else{
        echo "<script>
                alert('Pembuatan Akun Gagal')
            </script>";
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISTEM ASPMB</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background-color: #0b192c; /* Warna latar belakang Navy Gelap sesuai gambar */
            color: #e6f1ff;
            font-family: sans-serif;
        }
        .navbar-custom {
            background-color: #172a45 !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .navbar-custom .nav-link {
            color: #ebedf4 !important;
            transition: color 0.3s ease;
        }
        .navbar-custom .nav-link:hover {
            color: #4c82ff !important; 
        }

        /* Styling Tambahan untuk Menyamakan dengan Gambar */
        .auth-container {
            min-height: 80vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .auth-card {
            width: 100%;
            max-width: 480px; /* Lebar maksimal form agar proporsional */
        }
        .auth-title {
            font-size: 2.2rem;
            font-weight: 500;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }
        .auth-subtitle {
            font-size: 0.95rem;
            color: #cbd5e1;
            margin-bottom: 30px;
        }
        .form-label {
            font-size: 1.05rem;
            margin-bottom: 8px;
            color: #ffffff;
        }
        .form-control {
            background-color: #eef3ff !important; /* Warna input putih kebiruan */
            border: none;
            border-radius: 6px;
            padding: 12px 15px;
            font-size: 1rem;
            color: #000000 !important;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
        }
        .btn-custom-blue {
            background-color: #007bff; /* Biru cerah sesuai tombol login di gambar */
            border: none;
            border-radius: 6px;
            padding: 12px;
            font-size: 1.1rem;
            font-weight: 500;
            color: white;
            width: 100%;
            margin-top: 15px;
            transition: background-color 0.2s ease;
        }
        .btn-custom-blue:hover {
            background-color: #0069d9;
            color: white;
        }
    </style>
</head>
<body>
    
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="#">ASPMB</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">HOME</a></li>
                <li class="nav-item"><a class="nav-link" href="buatakun.php">REGISTRASI</a></li>
                <li class="nav-item"><a class="nav-link" href="login.php">LOGIN</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="auth-container">
    <div class="auth-card text-start">
        
        <div class="text-center">
            <h2 class="auth-title">REGISTRASI</h2>
            <p class="auth-subtitle">silahkan masukkan data untuk membuat akun baru!</p>
        </div>

        <form method="POST">
            <div class="mb-4">
                <label for="InputUsername1" class="form-label">Username:</label>
                <input type="text" class="form-control" id="InputUsername1" name="username" required>
            </div>

            <div class="mb-4">
                <label for="InputPassword1" class="form-label">Password:</label>
                <input type="password" class="form-control" id="InputPassword1" name="password" required>
            </div>

            <div class="mb-4">
                <label for="InputEmail1" class="form-label">Email:</label>
                <input type="email" class="form-control" id="InputEmail1" name="email" required>
            </div>
            <button type="submit" class="btn btn-custom-blue" name="buatakun">Submit</button>
        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>