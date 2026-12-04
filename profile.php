<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    echo "<script>alert('Anda belum login!');location='login.php'</script>";
}

$id_user = $_SESSION['id_user'];
$cek = $data->query("SELECT * FROM user WHERE id_user = '$id_user'");
$row = $cek->fetchArray();

if (isset($_POST['edit'])) {
    header("Location: edit-profile.php?id=$id_user");
}
  
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="css2/profile.css">
    <!-- Menggunakan Font Awesome untuk ikon -->
    <link rel="stylesheet" href="cdnjs.cloudflare.com">
    <link rel="icon" href="img/0.png">
</head>
<body>
    <div class="header-nav"><a class="header-nav" href="admin.php"><-- Kembali ke Beranda</a></div>

    <div class="container">
        <!-- Main Profile Section -->
        <div class="profile-main">
            <div class="profile-card">
                <img src="img/3.png" alt="Avatar" class="avatar">
                <h2><?= $row['nama_pengguna'] ?></h2>
                <?php if ($row['role'] == 'Penjual') { ?>
                <p>Toko : <?= $row['nama_depan'] ?></p>
                <?php } ?>
                <p><?= $row['alamat'] ?></p>
                <!-- <div class="btn-group">
                    <button class="btn-follow">Follow</button>
                    <button class="btn-message">Message</button>
                </div> -->
            </div>
            <div class="profile-info">
                <h3>Informasi Dasar</h3>
                <div class="info-group">
                    <strong>Nama Lengkap</strong>
                    <span><?= $row['nama_pengguna'] ?></span>
                </div>
                <div class="info-group">
                    <strong>Email</strong>
                    <span><?= $row['username'] ?></span>
                </div>
                <!-- <div class="info-group">
                    <strong>Phone</strong>
                    <span>(239) 816-9029</span>
                </div>
                <div class="info-group">
                    <strong>Mobile</strong>
                    <span>(320) 380-4539</span>
                </div> -->
                <div class="info-group">
                    <strong>Alamat</strong>
                    <span><?= $row['alamat'] ?></span>
                </div>
                <form method="post">
                    <button class="btn-edit" type="submit" name="edit">Edit</button>
                </form>
            </div>
        </div>

        <!-- Social Media Section -->
        <div class="social-section">
            <div class="social-item">
                <i class="fas fa-globe-americas"></i>
                <strong>Website</strong>
                <span>https://bootdey.com</span>
            </div>
            <div class="social-item">
                <i class="fab fa-github"></i>
                <strong>Github</strong>
                <span>bootdey</span>
            </div>
            <div class="social-item">
                <i class="fab fa-twitter"></i>
                <strong>Twitter</strong>
                <span>@bootdey</span>
            </div>
            <div class="social-item">
                <i class="fab fa-instagram"></i>
                <strong>Instagram</strong>
                <span>bootdey</span>
            </div>
            <div class="social-item">
                <i class="fab fa-facebook"></i>
                <strong>Facebook</strong>
                <span>bootdey</span>
            </div>
        </div>

        <!-- Project Status Section -->
        <!-- <div class="project-section">
            <div class="project-card">
                <h4>Project Status</h4>
                <div class="progress-item">
                    <span>Web Design</span>
                    <div class="progress-bar"><div style="width: 80%;"></div></div>
                </div>
                <div class="progress-item">
                    <span>Website Markup</span>
                    <div class="progress-bar"><div style="width: 72%;"></div></div>
                </div>
                <div class="progress-item">
                    <span>One Page</span>
                    <div class="progress-bar"><div style="width: 89%;"></div></div>
                </div>
                <div class="progress-item">
                    <span>Mobile Template</span>
                    <div class="progress-bar"><div style="width: 55%;"></div></div>
                </div>
            </div>
        </div>
    </div> -->
</body>
</html>
