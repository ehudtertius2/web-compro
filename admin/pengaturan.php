<?php
include '../koneksi/koneksi.php';

<<<<<<< HEAD
// hhanya melihat data yang di kirim dari halaman depan
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM settings ORDER BY id DESC"
);
$rows = mysqli_fetch_assoc($query);

// jika tombol simpan di tekan
if (isset($_POST['simpan'])) {
    $email      = $_POST['email'];
    $telp       = $_POST['telp'];
    $alamat     = $_POST['alamat'];
    $deskripsi  = $_POST['deskripsi'];

    // ada tidak id terbaru di dalam table settings
    $query = mysqli_query(
        $koneksi,
        "SELECT id FROM settings LIMIT 1"
    );
    // num rows : total data di dalam table
    if (mysqli_num_rows($query) > 0) {
        // update
        $data = mysqli_fetch_assoc($query);
        $id = $data['id'];
        $update = mysqli_query(
            $koneksi,
            "UPDATE settings SET 
        email='$email', telp='$telp', 
        alamat='$alamat', deskripsi='$deskripsi' WHERE id= '$id'"
        );
    } else {
        // insert
        $insert = mysqli_query($koneksi, "INSERT INTO 
        settings (email, telp, alamat, deskripsi) 
        VALUES ('$email','$telp','$alamat','$deskripsi')");
    }

    header("location:pengaturan.php");
=======
// hanya melihat data yang di kirim di halaman depan
$query = mysqli_query($koneksi, "SELECT * FROM settings Order by id DESC");
$rows = mysqli_fetch_assoc($query);

// Jika tombol simpan di tekan
if (isset($_POST['simpan'])) {
    $email = $_POST['email'];
    $telp = $_POST['telp'];
    $alamat = $_POST['alamat'];
    $deskripsi = $_POST['deskripsi'];

    // ada tidak id terbaru di dalam table settings
    $query = mysqli_query($koneksi, "SELECT id FROM settings LIMIT 1");
    // num rows : total data di dalam table
    if (mysqli_num_rows($query) > 0) {

        // update
        $data = mysqli_fetch_assoc($query);
        $id = $data['id'];
        $update = mysqli_query($koneksi, "UPDATE settings SET email='$email', telp='$telp', alamat='$alamat', deskripsi='$deskripsi' WHERE id= '$id'");
    } else {
        // insert
        $insert = mysqli_query($koneksi, "INSERT INTO settings (email, telp, alamat, deskripsi) VALUES ('$email','$telp','$alamat','$deskripsi')");
    }

    header("location:pengaturan.php");
    exit;
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

<<<<<<< HEAD
    <title>Dashboard - Web Compro</title>

    <?php include '_inc/css.php' ?>
=======
    <title>Kontak - Web Compro</title>

    <!-- Custom fonts for this template-->
    <?php include '_inc/css.php'; ?>
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include '_inc/sidebar.php'; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
<<<<<<< HEAD
                <?php include '_inc/nav.php' ?>
=======
                <?php include '_inc/nav.php'; ?>
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Pengaturan Umum</h1>
<<<<<<< HEAD

=======
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
<<<<<<< HEAD
                            <div class="card shadow">
                                <div class="card-header">
                                    <h6 class="m-0 font-weight-bold text-primary">Kontak Kami</h6>
=======
                            <!-- Kontak Content -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Pengaturan</h6>
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
                                </div>
                                <div class="card-body">
                                    <form action="" method="post">
                                        <div class="mb-3">
<<<<<<< HEAD
                                            <label for="" class="form-label">
                                                Logo
                                            </label>
=======
                                            <label for="" class="form-label">Logo</label>
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
                                            <input type="file" name="logo">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Email</label>
<<<<<<< HEAD
                                            <input type="email"
                                                class="form-control"
                                                name="email"
                                                placeholder="ex: email@gmail.com"
                                                value=" <?php echo isset($rows['email']) ? $rows['email'] : '' ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Telp</label>
                                            <input type="number"
                                                class="form-control"
                                                name="telp"
                                                placeholder="Masukkan no telp anda"
                                                value="<?php echo isset($rows['telp']) ? $rows['telp'] : '' ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Alamat</label>
                                            <textarea name="alamat" id="" class="form-control"><?php echo isset($rows['alamat']) ? $rows['alamat'] : '' ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Deskripsi</label>
                                            <textarea name="deskripsi" id="" class="form-control"><?php echo isset($rows['deskripsi']) ? $rows['deskripsi'] : '' ?></textarea>
=======
                                            <input type="email" class="form-control" name="email" placeholder="ex: email@gmail.com"
                                            value="<?php echo isset($rows['email'])? $rows['email']:'' ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Telp</label>
                                            <input type="number" class="form-control" name="telp" placeholder="Masukan no telp anda"
                                            value="<?php echo isset($rows['telp'])? $rows['telp']:'' ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Alamat</label>
                                            <textarea name="alamat" id="" class="form-control"><?php echo isset($rows['alamat'])? $rows['alamat']:'' ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Deskripsi</label>
                                            <textarea name="deskripsi" id="" class="form-control"><?php echo isset($rows['deskripsi'])? $rows['deskripsi']:'' ?></textarea>
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
                                        </div>
                                        <div class="mb-3">
                                            <button class="btn btn-primary" type="submit" name="simpan">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
<<<<<<< HEAD
            <?php include '_inc/footer.php' ?>
=======
            <?php include '_inc/footer.php'; ?>
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
<<<<<<< HEAD
    <!-- End of Page Wrapper -->
=======
    <!-- Page Wrapper -->
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
<<<<<<< HEAD
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
=======
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>

<<<<<<< HEAD
    <?php include '_inc/js.php' ?>
=======
    <!-- Bootstrap core JavaScript-->
    <?php include '_inc/js.php'; ?>
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0

</body>

</html>