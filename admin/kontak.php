<<<<<<< HEAD
<?php
include '../koneksi/koneksi.php';

// hhanya melihat data yang di kirim dari halaman depan
=======
<!-- <?php 
	session_start();
	if(!isset($_SESSION['nama'])) {
		header("Location:login.php");
		exit;
	}

?> -->

<?php include '../koneksi/koneksi.php';

// hanya melihat data yang dikirim dari halaman depan 
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM contacts ORDER BY id DESC"
);
$rows = mysqli_fetch_all($query, MYSQLI_ASSOC);
<<<<<<< HEAD
=======

>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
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

<<<<<<< HEAD
    <?php include '_inc/css.php' ?>
=======
    <?php include '_inc/css.php' ?> 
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
                <?php include '_inc/nav.php' ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Kontak Kami</h1>
<<<<<<< HEAD

                    </div>

                    <div class="row">
                        <div class="col-lg-12">
=======
                    </div>
                    

                    <div class="row">
                        <div class ="col-lg-12">
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
                            <div class="card shadow">
                                <div class="card-header">
                                    <h6 class="m-0 font-weight-bold text-primary">Kontak Kami</h6>
                                </div>
<<<<<<< HEAD
                                <div class="card-body">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Email</th>
                                                <th>Subject</th>
                                                <th>Pesan</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($rows as $index => $row): ?>
                                                <tr>
                                                    <td><?php echo $index += 1 ?></td>
                                                    <td><?php echo $row['nama'] ?></td>
                                                    <td><?php echo $row['email'] ?></td>
                                                    <td><?php echo $row['subject'] ?></td>
                                                    <td><?php echo $row['pesan'] ?></td>
                                                    <td>
                                                        <a
                                                            onclick="return confirm('Apakah anda yakin akan menghapus data ini??')"
                                                            class="btn btn-danger btn-sm">
                                                            Hapus
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach ?>
                                        </tbody>
                                    </table>
                                </div>
=======
                            <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Pesan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rows as $index => $row): ?>
                                <tr>
                                    <td><?php echo $index += 1 ?></td>
                                    <td><?php echo $row['nama'] ?></td>
                                    <td><?php echo $row['email'] ?></td>
                                    <td><?php echo $row['subject'] ?></td>
                                    <td><?php echo $row['pesan'] ?></td>
                                    <td>
                                        <a onclick="return confirm('Apakah anda yakin akan menghapus data ini??')" class="btn btn-danger btn-sm">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                        </div>
>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
                            </div>
                        </div>
                    </div>

<<<<<<< HEAD
=======
                        </div>
                    </div>

>>>>>>> 723072806b5f36a2192bcf6be6207829eb4e60f0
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