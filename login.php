<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $data = mysqli_query($conn,"SELECT * FROM users 
    WHERE email='$email' AND password='$password'");

    if(mysqli_num_rows($data)>0){
        $_SESSION['login']=true;
        header("location:index.php");
    }else{
        echo "<script>alert('Email atau password salah')</script>";
    }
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
<h2>Login 🌱</h2>

<form method="POST">
<input type="email" name="email" placeholder="Email" required>

<div class="password-box">
<input type="password" id="passlogin" name="password" placeholder="Password" required>
<span onclick="toggleLogin()">👁️</span>
</div>

<button name="login">Login</button>
</form>

<a href="register.php">Belum punya akun?</a>
</div>

<script>
function toggleLogin(){
    var x = document.getElementById("passlogin");
    if(x.type === "password"){
        x.type = "text";
    }else{
        x.type = "password";
    }
}
</script>