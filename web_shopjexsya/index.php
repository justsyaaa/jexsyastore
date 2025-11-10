<?php
session_start();
$conn = new mysqli("localhost","root","","web_shopjexsya");
if ($conn->connect_error) { die("Connection failed: ".$conn->connect_error); }

// ===== REGISTER =====
if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $whatsapp = $_POST['whatsapp'];

    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if($check->num_rows>0){
        $error = "Username sudah digunakan!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username,password,whatsapp) VALUES (?,?,?)");
        $stmt->bind_param("sss",$username,$password,$whatsapp);
        $stmt->execute();
        $stmt->close();
        $success = "Registrasi berhasil! Silahkan login.";
    }
}

// ===== LOGIN =====
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$username'");
    if($result->num_rows>0){
        $user = $result->fetch_assoc();
        if(password_verify($password,$user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: terms.php"); // lanjut ke Syarat & Ketentuan
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login & Register</title>
<style>
body{font-family:sans-serif;background:#111;color:#fff;margin:0;padding:0;display:flex;justify-content:center;align-items:center;min-height:100vh;}
.container{background: rgba(0,0,0,0.85); padding:30px; border-radius:10px; width:380px; position:relative;}
h2{text-align:center;color:#0ff; display:flex; align-items:center; justify-content:center;}
h2 img{width:32px; height:32px; margin-left:10px;} /* icon lebih besar */
input{width:100%;padding:10px;margin:10px 0;border-radius:5px;border:none;}
.password-toggle{display:flex;justify-content:flex-end;margin-top:-30px;margin-bottom:10px;font-size:12px;cursor:pointer;color:#0ff; user-select:none;}
button{width:100%;padding:10px;margin-top:10px;border:none;border-radius:5px;background:linear-gradient(270deg,#ff0000,#00ffff,#ff00ff,#00ff00);background-size:600% 600%;animation:neon 3s ease infinite;color:#fff;cursor:pointer;font-weight:bold;}
button:hover{filter:brightness(1.2);}
@keyframes neon{0%{background-position:0% 50%;}50%{background-position:100% 50%;}100%{background-position:0% 50%;}}
.toggle-text{color:#0ff; cursor:pointer; text-align:center; margin-top:10px; text-decoration:underline;}
.marquee{background: rgba(0,0,0,0.8); padding:10px; overflow:hidden; white-space:nowrap; box-sizing:border-box; margin-top:20px;}
.marquee span{display:inline-block; padding-left:100%; animation: scroll 10s linear infinite;}
@keyframes scroll{0% {transform:translateX(0);} 100% {transform:translateX(-100%);}}
.error{color:red;text-align:center;}
.success{color:lime;text-align:center;}
</style>
</head>
<body>

<div class="container">

<!-- ===== LOGIN ===== -->
<div id="login-form">
    <h2>Login <img src="assets/img/syalogo.jpg" alt="Login Icon"></h2>
    <?php if(isset($error)) echo '<p class="error">'.$error.'</p>'; ?>
    <?php if(isset($success)) echo '<p class="success">'.$success.'</p>'; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" id="login-password" required>
        <div class="password-toggle" onclick="togglePassword('login-password', this)">Show</div>
        <button type="submit" name="login">Login</button>
    </form>
    <p class="toggle-text" onclick="showRegister()">Belum punya akun? Daftar di sini</p>
</div>

<!-- ===== REGISTER ===== -->
<div id="register-form" style="display:none;">
    <h2>Register <img src="assets/img/syalogo.jpg" alt="Register Icon"></h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" id="reg-password" required>
        <div class="password-toggle" onclick="togglePassword('reg-password', this)">Show</div>
        <input type="text" name="whatsapp" placeholder="Nomor WhatsApp" required>
        <button type="submit" name="register">Register</button>
    </form>
    <p class="toggle-text" onclick="showLogin()">Sudah punya akun? Login di sini</p>
</div>

<div class="marquee"><span>Selamat datang! Semua transaksi wajib melalui admin || Jangan lupa menggunakan jasa admin || Promo terbaru tersedia!</span></div>

</div>

<script>
function showRegister(){
    document.getElementById('login-form').style.display = 'none';
    document.getElementById('register-form').style.display = 'block';
}
function showLogin(){
    document.getElementById('register-form').style.display = 'none';
    document.getElementById('login-form').style.display = 'block';
}
function togglePassword(id, elem){
    var x = document.getElementById(id);
    if(x.type === "password"){
        x.type = "text";
        elem.textContent = "Hide";
    } else {
        x.type = "password";
        elem.textContent = "Show";
    }
}
</script>

</body>
</html>