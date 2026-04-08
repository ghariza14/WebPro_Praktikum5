<?php
include 'koneksi.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM laporan WHERE id='$id'");

    echo "<script>
        alert('Data berhasil dihapus!');
        window.location='index.php';
    </script>";
} else {
    echo "<script>
        alert('Data tidak ditemukan!');
        window.location='index.php';
    </script>";
}
?>