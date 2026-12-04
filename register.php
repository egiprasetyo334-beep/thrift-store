<?php
include 'koneksi.php';
session_start();

if (isset($_POST['register'])) {
    $nama_pengguna = $_POST['nama_pengguna'];
    $username = $_POST['username'];
    $no_telp = $_POST['no_telp']; // Menangkap data nomor telepon
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role']; 

    if ($password !== $confirm_password) {
        echo "<script>alert('Konfirmasi password tidak cocok!');</script>";
    } else {
        $cek_user = $data->query("SELECT * FROM user WHERE username = '$username'");
        $row_user = $cek_user ? $cek_user->fetchArray() : false;

        if ($row_user) {
            echo "<script>alert('Username sudah digunakan! Silakan pilih username lain.');</script>";
        } else {
            // Menambahkan kolom no_telp ke dalam query INSERT
            $insert = $data->query("INSERT INTO user (nama_pengguna, username, no, password, role) VALUES ('$nama_pengguna', '$username', '$no_telp', '$password', '$role')");

            if ($insert) {
                echo "<script>
                        alert('Pendaftaran berhasil! Silakan login.');
                        window.location.href = 'login.php';
                      </script>";
                exit;
            } else {
                echo "<script>alert('Gagal melakukan pendaftaran. Coba lagi!');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Thrift Store</title>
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

        .register-container {
            background: #FFFFFF;
            width: 100%;
            max-width: 420px; 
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
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            font-size: 14px;
            border: 1px solid #DDD;
            border-radius: 4px;
            outline: none;
            transition: all 0.3s ease;
            background-color: #FFF;
        }

        .form-control:focus {
            border-color: var(--dark-color);
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        select.form-control {
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://w3.org' width='24' height='24' viewBox='0 0 24 24' fill='%236C757D'><path d='M7 10l5 5 5-5z'/></svg>");
            background-repeat: no-repeat;
            background-position: right 15px center;
        }

        .btn-register {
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
            margin-top: 10px;
        }

        .btn-register:hover {
            background-color: #333333;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: var(--text-muted);
        }

        .login-link a {
            color: var(--dark-color);
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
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

    <div class="register-container">
        <div class="brand-title">
            <a href="index.php">Thrift Store</a>
        </div>
        <div class="brand-subtitle">Buat Akun Baru</div>

        <form action="" method="POST">
            <div class="form-group">
                <label for="nama_pengguna">Nama Lengkap</label>
                <input type="text" id="nama_pengguna" name="nama_pengguna" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Pilih username Anda" required>
            </div>

            <!-- Input Baru: Nomor Telepon -->
            <div class="form-group">
                <label for="no_telp">Nomor Telepon</label>
                <input type="tel" id="no_telp" name="no_telp" class="form-control" placeholder="Masukkan nomor telepon/WA" pattern="[0-9]+" title="Hanya boleh memasukkan angka" required>
            </div>

            <div class="form-group">
                <label for="role">Mendaftar Sebagai</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="User" selected>Pembeli (User)</option>
                    <option value="Penjual">Penjual</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Buat password" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Ulangi password" required>
            </div>

            <button type="submit" name="register" class="btn-register">Daftar</button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="login.php">Login Sekarang</a>
        </div>
        
        <div class="footer-text">
            © Thrift Store. All Rights Reserved.<br>Designed by Egi Seto
        </div>
    </div>

</body>
</html>

