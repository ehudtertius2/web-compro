<?php
include '../koneksi/koneksi.php';

// hhanya melihat data yang di kirim dari halaman depan
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM abouts ORDER BY id DESC"
);
$rows = mysqli_fetch_all($query, MYSQLI_ASSOC);

//jika tombol simpan ditekan
if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telp = $_POST['telp'];
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $deskripsi = $_POST['deskripsi'];

//upload file
//$_FILES: buat get data dari inputan ber tipe file
$file = "";
if(isset($_FILES['file'])) {
    $namaFile = $_FILES['file']['name'];
    $tmpFILE = $_FILES['file']['tmp_name'];
    $sizeFILE = $_FILES['file']['size'];
    $error = $_FILES['file']['error'];

    if($sizeFILE > 2*1024*1024){
        exit('ukuran file lebih dari 2mb, terlalu gede woy');
    }
    
    $extensionValid = ['pdf', 'png', 'jpg', 'jpeg'];
    $extension = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    //in array =
    if(!in_array($extension, $extensionValid)){
        exit('Extensi tidak valid!');

    }
    $namaFileBaru = uniqid() . "" . time() . "." . $extension;
    $pathUpload = "uploads";
    // $move_uploade_file()
    if(!move_uploaded_file($tmpFILE, $pathUpload . "/" . $namaFileBaru)) {
        exit('Gambar gagal terupload');
    }
    $file = $namaFileBaru;
}

$insert = mysqli_query($koneksi, "INSERT INTO abouts (nama, email, telp, alamat, tanggal_lahir, deskripsi, kode_pos, file)
 VALUES ('$nama','$email','$telp','$alamat','$tanggal_lahir','$deskripsi','$kode_pos','$file')");
header('location:about.php');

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

    <title>Dashboard - Web Compro</title>

    <?php include '_inc/css.php' ?>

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
                <?php include '_inc/nav.php' ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Tentang Kami</h1>

                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card shadow">
                                <div class="card-header">
                                    <h6 class="m-0 font-weight-bold text-primary">Tentang Kami</h6>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="mb-3">
                                            <label for="">Nama</label>
                                            <input type="text" class="form-control" name="nama" placeholder="Masukkan nama anda">  
                                        </div>
                                        <div class="mb-3">
                                            <label for="">Email</label>
                                            <input type="email" class="form-control" name="email" placeholder="Masukkan email anda">  
                                        </div>
                                        <div class="mb-3">
                                            <label for="">Telp</label>
                                            <input type="number" class="form-control" name="telp" placeholder="Masukkan telp anda">  
                                        </div>
                                        <div class="mb-3">
                                            <label for="">Tanggal Lahir</label>
                                            <input type="date" class="form-control" name="tanggal_lahir" placeholder="Masukkan tanggal lahir anda">  
                                        </div>
                                        <div class="mb-3">
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <label for="">Alamat</label>
                                                    <textarea type="alamat" class="form-control" name="alamat" placeholder="Masukkan nama anda"></textarea>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="">Kode Pos</label>
                                                        <input type="number" class="form-control" name="kode_pos" placeholder="Masukkan kode pos">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="mb-3">
                                            <label for="">File</label>
                                            <input type="file" name="file">  
                                        </div>
                                        <div class="mb-3">
                                            <label for="">Deskripsi</label>
                                            <textarea type="deskripsi" id="deskripsi" name="deskripsi" class="form-control"></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="">submit</label>
                                            <button type="submit" class="btn btn-primary" name="simpan"> Simpan </button>  
                                            <a href="about.php" class="text-decoration">Kembali</a>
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
            <?php include '_inc/footer.php' ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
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

    <?php include '_inc/js.php' ?>

</body>

</html>