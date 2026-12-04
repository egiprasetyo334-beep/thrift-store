<?php
include 'koneksi.php';
session_start();

$id = isset($_GET['id']) ? $_GET['id'] : '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $cek = $data->query("SELECT * FROM user WHERE username = '$username' AND password = '$password'");
    $cek2 = $data->query("SELECT * FROM user WHERE username = '$username'");

    $row = $cek ? $cek->fetchArray() : false;
    $row2 = $cek2 ? $cek2->fetchArray() : false;

    if ($row) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['id_user'] = $row['id_user'];
        $_SESSION['nama_pengguna'] = $row['nama_pengguna'];
        
        if ($row['role'] == 'Admin') {
            header("location:admin.php");
            exit;
        } else if ($row['role'] == 'User' || $row['role'] == 'Penjual') {
            header("location:detail.php?id=$id");
            exit;
        }
    } else if ($row2) {
         echo "<script>alert('Password salah!')</script>";
    } else {
         echo "<script>alert('Username tidak ditemukan!')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Thrift Store</title>
    <style>
        :root {
            --primary-color: #FFD700; 
            --dark-color: #1A1A1A;    
            --light-color: #F8F9FA;   
            --text-muted: #6C757D;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--light-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-container {
            background: #FFFFFF;
            width: 100%;
            max-width: 400px; 
            margin: 20px;
            padding: 40px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-top: 5px solid var(--primary-color);
        }

        .brand-title {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .brand-title a {
          color: var(--dark-color);
          text-decoration: none;
          transition: color 0.2s ease;
        }

        .brand-title a:hover {
          color: #444444; 
        }


        .brand-subtitle {
            text-align: center;
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
        }

        /* Pembungkus Input Password & Logo Mata */
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            font-size: 14px;
            border: 1px solid #DDD;
            border-radius: 4px;
            outline: none;
            transition: all 0.3s ease;
        }

        /* Memberikan ruang di kanan agar teks password tidak tertutup logo */
        .form-control-password {
            padding-right: 45px;
        }

        .form-control:focus {
            border-color: var(--dark-color);
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        /* Styling Tombol Mata SVG */
        .toggle-password {
            position: absolute;
            right: 15px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
            fill: var(--text-muted);
            transition: fill 0.2s ease;
        }

        .toggle-password:hover svg {
            fill: var(--dark-color);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-options a {
            color: var(--text-muted);
            text-decoration: none;
        }

        .form-options a:hover {
            color: var(--dark-color);
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: var(--dark-color);
            color: #FFFFFF;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-login:hover {
            background-color: #333333;
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: var(--text-muted);
        }

        .register-link a {
            color: var(--dark-color);
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
        
        .footer-text {
            text-align: center;
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <div class="login-container">
    <div class="brand-title">
    <a href="index.php">Thrift Store</a>
</div>

        <div class="brand-subtitle">Marketplace Barang Bekas</div>

        <form action="" method="POST">
            <div class="form-group">
                <label for="username">Email atau Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username Anda" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" class="form-control form-control-password" placeholder="Masukkan password Anda" required>
                    
                    <!-- Tombol Toggle Mata Menggunakan Inline SVG -->
                    <button type="button" id="togglePassword" class="toggle-password" title="Lihat Password">
                        <!-- Default: Icon Mata Terbuka -->
                        <svg id="eyeIcon" viewBox="0 0 24 24" xmlns="http://w3.org">
                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="form-options">
                <label style="display: flex; align-items: center; gap: 5px;">
                    <input type="checkbox" name="remember"> Ingat Saya
                </label>
                <a href="#">Lupa Password?</a>
            </div>

            <button type="submit" name="login" class="btn-login">Login</button>
        </form>

        <div class="register-link">
            Belum punya akun? <a href="register.php">Daftar Sekarang</a>
        </div>
        
        <div class="footer-text">
            © Thrift Store. All Rights Reserved.<br>Designed by Egi Seto
        </div>
    </div>

    <!-- JavaScript untuk Fungsi Intuitif Buka Tutup Mata -->
    <script>
        const passwordInput = document.getElementById('password');
        const togglePasswordButton = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        // Path SVG untuk mata terbuka dan mata tertutup (coret)
        const eyeOpenPath = "M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z";
        const eyeClosePath = "M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.82l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.74-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.01-.16c0-2.76-2.24-5-5-5l-.16.01z";

        togglePasswordButton.addEventListener('click', function () {
            // Cek tipe input saat ini
            const isPassword = passwordInput.getAttribute('type') === 'password';
            
            // Ubah tipe input antara password atau text
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            
            // Ubah bentuk ikon SVG berdasarkan status
            eyeIcon.querySelector('path').setAttribute('d', isPassword ? eyeClosePath : eyeOpenPath);
            
            // Ubah teks panduan/title tombol
            togglePasswordButton.setAttribute('title', isPassword ? 'Sembunyikan Password' : 'Lihat Password');
        });
    </script>
</body>
</html>
