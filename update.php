<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM laporan WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $lokasi = $_POST['lokasi'];
    $tanggal = $_POST['tanggal'];

    // cek apakah upload foto baru
    if($_FILES['foto']['name'] != ""){
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp,"uploads/".$foto);

        mysqli_query($conn,"UPDATE laporan SET 
        judul='$judul',
        kategori='$kategori',
        deskripsi='$deskripsi',
        lokasi='$lokasi',
        tanggal='$tanggal',
        foto='$foto'
        WHERE id='$id'");
    }else{
        mysqli_query($conn,"UPDATE laporan SET 
        judul='$judul',
        kategori='$kategori',
        deskripsi='$deskripsi',
        lokasi='$lokasi',
        tanggal='$tanggal'
        WHERE id='$id'");
    }

    echo "<script>alert('Data berhasil diupdate');location='index.php';</script>";
}
?>