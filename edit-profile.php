<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    echo "<script>alert('Anda belum login!');location='login.php'</script>";
}

$id_user = $_SESSION['id_user'];
$cek = $data->query("SELECT user.*, barang.* FROM barang
    JOIN user ON barang.user_id = user.id_user
    WHERE user_id = '$id_user'
");
$row = $cek->fetchArray();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
    <link rel="stylesheet" href="css2/style.css">
</head>
<body>
    <?php if ($_SESSION['role'] == 'Penjual') { ?>
    <div class="container">
        <div class="profile-card">
            <div class="avatar-section">
                <!-- Placeholder untuk Avatar -->
                <?php if ($row['profil']) { ?>
                <img class="avatar-placeholder" src="img/<?= $row['profil'] ?>" alt="Avatar">
                <?php } ?>
                <?php if ($row['profil'] == '') { ?>
                <img class="avatar-placeholder" src="img/1.webp" alt="Avatar">
                <?php } ?>
                <!-- <div class="avatar-placeholder"> -->
                    <!-- Icon user, bisa ditambahkan via Font Awesome jika diinginkan -->
                <!-- </div> -->
            </div>
            <div class="form-section">
                <form action="#" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" id="name" value="<?= $row['nama_pengguna'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="name">Nama Toko</label>
                        <input type="text" id="name" value="<?= $row['nama_depan'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input type="email" id="email" value="<?= $row['username'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="oldPassword">Password Lama</label>
                        <input type="password" id="oldPassword" value="<?= $row['password'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="newPassword">Password Baru</label>
                        <input type="password" id="newPassword">
                    </div>
                    
                    <div class="form-group file-upload-group">
                        <label>Ganti Foto Profil</label>
                        <div class="file-input-wrapper">
                            <?php if ($row['profil']) { ?>
                            <img src="img/<?= $row['profil'] ?>" alt="Upload Icon" class="upload-icon">
                            <?php } ?>
                            <input type="file" id="profilePhoto">
                            <!-- <span class="file-name">Gambar belum dipilih</span> -->
                        </div>
                    </div>

                    <button type="submit" class="btn-save">Update Profil</button>
                </form>
            </div>
        </div>
    </div>
    <?php } ?>


    
    <?php if ($_SESSION['role'] == 'User' || $_SESSION['role'] == 'Admin') { ?>
    <div class="container">
        <div class="profile-card">
            <div class="avatar-section">
                <!-- Placeholder untuk Avatar -->
                <?php if ($row['profil']) { ?>
                <img class="avatar-placeholder" src="img/<?= $row['profil'] ?>" alt="Avatar">
                <?php } ?>
                <?php if ($row['profil'] == '') { ?>
                <img class="avatar-placeholder" src="img/1.webp" alt="Avatar">
                <?php } ?>
                <!-- <div class="avatar-placeholder"> -->
                    <!-- Icon user, bisa ditambahkan via Font Awesome jika diinginkan -->
                <!-- </div> -->
            </div>
            <div class="form-section">
                <form action="#" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" id="name" value="<?= $row['nama_pengguna'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input type="email" id="email" value="<?= $row['username'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="oldPassword">Password Lama</label>
                        <input type="password" id="oldPassword" value="<?= $row['password'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="newPassword">Password Baru</label>
                        <input type="password" id="newPassword" placeholder="Isi jika ingin mengganti password">
                    </div>

                    <div class="form-group file-upload-group">
                        <label>Ganti Foto Profil</label>
                        <div class="file-input-wrapper">
                            <?php if ($row['profil']) { ?>
                            <img src="img/<?= $row['profil'] ?>" alt="Upload Icon" class="upload-icon">
                            <?php } ?>
                            <input type="file" id="profilePhoto">
                            <!-- <span class="file-name">Gambar belum dipilih</span> -->
                        </div>
                    </div>

                    <button type="submit" class="btn-save">Update Profil</button>
                </form>
            </div>
        </div>
    </div>
    <?php } ?>
</body>
</html>
