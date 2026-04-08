<?php
include 'koneksi.php';

$kategori = $_POST['kategori'];
$deskripsi = $_POST['deskripsi'];
$lokasi = $_POST['lokasi'];
$tanggal = $_POST['tanggal'];

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp,"uploads/".$foto);

mysqli_query($conn,"INSERT INTO laporan 
(kategori,deskripsi,lokasi,tanggal,foto)
VALUES
('$kategori','$deskripsi','$lokasi','$tanggal','$foto')");

echo "<script>
alert('Laporan berhasil ditambahkan');
window.location='index.php';
</script>";
?>