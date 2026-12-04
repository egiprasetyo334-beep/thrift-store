<?php
include 'koneksi.php';
$id = $_GET['id'];

if (isset($_POST['submit'])) {
    $rating = $_POST['rating'];
    $bintang = $_POST['bintang'];
    // $id_buku = $_POST['id_buku'];
    $id_user = $_SESSION['id_user'];
    $data->exec("INSERT INTO rating (id_buku, id_user, review, bintang) VALUES ('$id', '$_SESSION[id_user]', '$rating', '$bintang')");
    echo "<script>alert('Terima kasih atas penilaian Anda!')</script>";
    $data->exec("PRAGMA foreign_keys = OFF");
} else {
    $data->exec("PRAGMA foreign_keys = ON");
}
?>
<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Rating</h3></div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputRating" type="text" name="rating" />
                                <label for="inputRating">Review</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputBintang" type="number" name="bintang" />
                                <label for="inputBintang">Bintang</label>
                            </div>
                            <div class="form-floating mb-3">
                                <div class="d-grid"><button class="btn btn-primary btn-block" name="submit">Beri Nilai</button>
                            </div></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>