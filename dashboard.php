<?php
session_start();
include "config.php";

$nim = "";
$nama = "";
$jurusan = "";
$alamat = "";
$fakultas = "";
$op = "";
$id = "";

if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}

if ($op == 'edit') {
    $id = $_GET['id'];
    $query2 = "SELECT * FROM data_mahasiswa WHERE id = '$id'";
    $q3 = mysqli_query($koneksi, $query2);
    $r1 = mysqli_fetch_array($q3);
    $nim = $r1['nim'];
    $nama = $r1['nama'];
    $jurusan = $r1['jurusan'];
    $alamat = $r1['alamat'];
    $fakultas = $r1['fakultas'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .mx-auto {
            width: 800px;
        }
    </style>
</head>

<body>
    <div class="mx-auto">
        <div class="card mt-5">
            <div class="card-header">Create / edit data </div>
            <div class="card-body">
                <?php if (isset($_SESSION['error'])) { ?>
                    <div class="alert alert-danger" role="alert">
                        <?php
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                        ?>
                    </div>
                <?php } ?>

                <?php if (isset($_SESSION['sukses'])) { ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $_SESSION['sukses'];
                        unset($_SESSION['sukses']);
                        ?>
                    </div>
                <?php
                } ?>
                <form action="input-process.php" method="post">
                    <input type="hidden" name="op" id="op" value="<?php echo $op ?>">
                    <input type="hidden" name="id" id="id" value="<?php echo $id ?>">
                    <div class=" mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim" value="<?php echo $nim ?>">
                    </div>
                    <div class="mb-3">
                        <label for="Nama" class="form-label">Nama Mahasiswa</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $nama ?>">
                    </div>
                    <div class="mb-3">
                        <label for="jurusan" class="form-label">Jurusan</label>
                        <input type="jurusan" class="form-control" id="jurusan" name="jurusan" value="<?php echo $jurusan ?>">
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="alamat" name="alamat" value="<?php echo $alamat ?>">
                    </div>
                    <div class="mb-3">
                        <label for="fakultas" class="form-label">Fakultas</label>
                        <input type="text" class="form-control" id="fakultas" name="fakultas" value="<?php echo $fakultas ?>">
                    </div>

                    <button type="submit" name="submit" id="submit" class=" btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
        <div class="card mt-5">
            <div class="card-header bg-secondary text-white">Data Mahasiswa </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th>alamat</th>
                            <th>Fakultas</th>
                            <th>Aksi</th>
                        </tr>
                    <tbody>

                        <?php
                        $query1 = "SELECT * FROM data_mahasiswa";
                        $q2 = mysqli_query($koneksi, $query1);
                        $urut = 1;
                        while ($r2 = mysqli_fetch_array($q2)) {
                            $id = $r2['id'];
                            $nim = $r2['nim'];
                            $nama = $r2['nama'];
                            $jurusan = $r2['jurusan'];
                            $alamat = $r2['alamat'];
                            $fakultas = $r2['fakultas'];


                        ?>
                            <tr>
                                <th scope="row"> <?php echo $urut++ ?></th>
                                <td scope="row"><?php echo $nim ?></td>
                                <td scope="row"><?php echo $nama ?></td>
                                <td scope="row"><?php echo $jurusan ?></td>
                                <td scope="row"><?php echo $alamat ?></td>
                                <td scope="row"><?php echo $fakultas ?></td>
                                <td scope="row">
                                    <a href="dashboard.php?op=edit&id=<?php echo $id ?>"><button type="button" class="btn btn-primary">Edit</button></a>
                                    <a href="input-process.php?op=delete&id=<?php echo $id ?>" onclick="return confirm('Yakin mau hapus data ini?')"><button type="button" class="btn btn-danger">Delete</button></a>

                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    <script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>