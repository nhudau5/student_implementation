<?php
session_start();
include "config.php";

if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}

if ($op == 'delete') {
    $id = $_GET['id'];
    $query5 = "DELETE FROM data_mahasiswa WHERE id = $id";
    $q5 = mysqli_query($koneksi, $query5);
    if ($q5) {
        $_SESSION['sukses'] = "data berhasil dihapus";
    } else {
        $_SESSION['error'] = "data gagal dihapus";
    }
    header("Location: dashboard.php");
    exit();
}


if (isset($_POST['submit'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $alamat = $_POST['alamat'];
    $fakultas = $_POST['fakultas'];
    $id = $_POST['id'];
    $op =  $_POST['op'];

    if ($nim && $nama && $jurusan && $alamat && $fakultas) {
        if ($op == 'edit') {
            $query4 = "UPDATE data_mahasiswa SET nim = '$nim',nama = '$nama',jurusan = '$jurusan', alamat = '$alamat',fakultas = '$fakultas' WHERE id = '$id'";
            $q4 = mysqli_query($koneksi, $query4);
            if ($q4) {
                $_SESSION['sukses'] = "data berhasil diupdate";
            } else {
                $_SESSION['error'] = "data gagal diupdate";
            }
        } else {
            $query = "INSERT INTO data_mahasiswa(nim,nama,jurusan,alamat,fakultas) values ('$nim','$nama','$jurusan','$alamat','$fakultas')";
            $q1 = mysqli_query($koneksi, $query);
            if ($q1) {
                $_SESSION['sukses'] = "data berhasil masuk";
            } else {
                $_SESSION['error'] = "data gagal dimasukan";
            }
        }
    } else {
        $error = "Silahkan masukkan data";
    }

    header("Location: dashboard.php");
    exit();
}
