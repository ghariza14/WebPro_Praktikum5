<?php 
include 'koneksi.php';

if(isset($_POST['register'])){
    mysqli_query($conn,"INSERT INTO users 
    (nama,alamat,email,password)
    VALUES(
    '$_POST[nama]',
    '$_POST[alamat]',
    '$_POST[email]',
    '$_POST[password]'
    )");

    echo "<script>alert('Registrasi berhasil');location='login.php';</script>";
}
?>

<style>
body{
    font-family:Segoe UI;
    background:#eef7f0;
}
.card{
    width:350px;
    margin:auto;
    margin-top:80px;
    background:white;
    padding:20px;
    border-radius:10px;
}
input,button{
    width:100%;
    padding:10px;
    margin:5px 0;
}
button{
    background:#4caf50;
    color:white;
    border:none;
}
.password-box{
    position:relative;
}
.password-box span{
    position:absolute;
    right:10px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
}
</style>

<div class="card">
<h2>Registrasi 🌱</h2>

<form method="POST">
<input type="text" name="nama" placeholder="Nama" required>
<input type="text" name="alamat" placeholder="Alamat" required>
<input type="email" name="email" placeholder="Email" required>

<div class="password-box">
<input type="password" id="password" name="password" placeholder="Password" required>
<span onclick="togglePass()">👁️</span>
</div>

<button name="register">Daftar</button>
</form>

<a href="login.php">Sudah punya akun?</a>
</div>

<script>
function togglePass(){
    var x = document.getElementById("password");
    if(x.type === "password"){
        x.type = "text";
    }else{
        x.type = "password";
    }
}
</script>