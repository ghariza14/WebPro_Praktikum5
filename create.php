<?php include 'koneksi.php'; ?>

<style>
body{
    font-family:Segoe UI;
    background:#eef7f0;
}

.card{
    width:420px;
    margin:auto;
    margin-top:40px;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
}

h3{
    text-align:center;
    margin-bottom:20px;
}

input,select,textarea{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ddd;
    border-radius:6px;
}

button{
    width:100%;
    padding:12px;
    background:#4caf50;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#43a047;
}
</style>

<div class="card">
<h3>Tambah Laporan 🌱</h3>

<form method="POST" action="store.php" enctype="multipart/form-data">

<label>Kategori</label>
<select name="kategori" required>
<option value="">Pilih Kategori</option>
<option>Sampah</option>
<option>Drainase</option>
<option>Banjir</option>
</select>

<label>Deskripsi</label>
<textarea name="deskripsi" placeholder="Jelaskan kondisi lingkungan..." rows="5"></textarea>

<label>Lokasi</label>
<input type="text" name="lokasi" required>

<label>Tanggal</label>
<input type="date" name="tanggal" required>

<label>Upload Foto</label>
<input type="file" name="foto" required>

<button type="submit">Simpan Laporan</button>

</form>
</div>