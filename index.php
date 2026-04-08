```php
<?php 
session_start();
include 'koneksi.php'; 

if(!isset($_SESSION['login'])){
    header("Location:login.php");
}
?>

<style>
body{
    font-family:Segoe UI;
    background:#eef7f0;
}

.container{
    width:90%;
    margin:auto;
    margin-top:30px
}

table{
    width:100%;
    background:white;
    border-collapse:collapse
}

th{
    background:#4caf50;
    color:white;
    padding:10px
}

td{
    padding:10px;
    border-bottom:1px solid #ddd
}

a{
    padding:5px 10px;
    color:white;
    background:red;
    border-radius:5px;
    text-decoration:none
}

.top{
    display:flex;
    justify-content:space-between
}

.btn{
    background:#4caf50;
    color:white;
    padding:10px;
    text-decoration:none;
    border-radius:5px
}
</style>

<div class="container">
<div class="top">
<h2>🌱 Dashboard GREENDAYEUH</h2>
<a href="logout.php" class="btn">Logout</a>
</div>

<br>
<a href="create.php" class="btn">+ Tambah Laporan</a>

<table>
<tr>
<th>No</th>
<th>Kategori</th>
<th>Deskripsi</th>
<th>Lokasi</th>
<th>Tanggal</th>
<th>Foto</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
$data=mysqli_query($conn,"SELECT * FROM laporan");
while($d=mysqli_fetch_array($data)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= isset($d['kategori']) ? $d['kategori'] : '' ?></td>
<td><?= isset($d['deskripsi']) ? $d['deskripsi'] : '' ?></td>
<td><?= isset($d['lokasi']) ? $d['lokasi'] : '' ?></td>
<td><?= isset($d['tanggal']) ? $d['tanggal'] : '' ?></td>

<td>
<?php if(!empty($d['foto'])){ ?>
<img src="uploads/<?= $d['foto'] ?>" width="60">
<?php } ?>
</td>

<td>
<a href="delete.php?id=<?= $d['id'] ?>" 
onclick="return confirm('Yakin mau hapus laporan ini?')">
Hapus
</a>
</td>
</tr>
<?php } ?>
</table>
</div>
```
