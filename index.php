<?php
require "config.php";

$error = "";

if($_SERVER['REQUEST_METHOD']=="POST"){
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $q = mysqli_query($conn,"
        SELECT id,role 
        FROM users 
        WHERE username='$username'
          AND password='$password'
          AND status=1
        LIMIT 1
    ");

    if(mysqli_num_rows($q)==1){
        $u = mysqli_fetch_assoc($q);
        $_SESSION['uid']  = $u['id'];
        $_SESSION['role'] = $u['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    box-sizing:border-box;
    font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;
}
body{
    margin:0;
    min-height:100vh;
    background:linear-gradient(135deg,#eef2f7,#dbe4f0);
    display:flex;
    align-items:center;
    justify-content:center;
}

/* ===== CARD ===== */
.login-box{
    width:100%;
    max-width:380px;
    background:#fff;
    padding:32px;
    border-radius:10px;
    box-shadow:0 20px 40px rgba(0,0,0,.12);
}

/* ===== TITLE ===== */
.login-box h2{
    margin:0 0 8px;
    text-align:center;
    font-size:22px;
    color:#111827;
}
.login-box p{
    margin:0 0 24px;
    text-align:center;
    font-size:14px;
    color:#6b7280;
}

/* ===== INPUTS ===== */
.input-group{
    margin-bottom:16px;
}
.input-group label{
    display:block;
    font-size:13px;
    margin-bottom:6px;
    color:#374151;
}
.input-group input{
    width:100%;
    padding:11px 12px;
    border:1px solid #d1d5db;
    border-radius:6px;
    font-size:14px;
}
.input-group input:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 1px #2563eb;
}

/* ===== BUTTON ===== */
button{
    width:100%;
    padding:12px;
    background:#2563eb;
    border:none;
    border-radius:6px;
    color:#fff;
    font-size:15px;
    font-weight:500;
    cursor:pointer;
}
button:hover{
    background:#1e40af;
}

/* ===== ERROR ===== */
.error{
    margin-top:14px;
    padding:10px;
    background:#fee2e2;
    color:#991b1b;
    font-size:14px;
    border-radius:6px;
    text-align:center;
}

/* ===== FOOTER ===== */
.footer{
    margin-top:20px;
    text-align:center;
    font-size:12px;
    color:#6b7280;
}

/* ===== MOBILE ===== */
@media(max-width:480px){
    .login-box{
        padding:24px;
        border-radius:0;
        height:100vh;
        max-width:none;
        box-shadow:none;
        display:flex;
        flex-direction:column;
        justify-content:center;
    }
}
</style>
</head>

<body>

<div class="login-box">
    <h2>System Login</h2>
    <p>Enter your credentials to continue</p>

    <form method="post" autocomplete="off">
        <div class="input-group">
            <label>Username</label>
            <input name="username" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input name="password" type="password" required>
        </div>

        <button type="submit">Login</button>

        <?php if($error): ?>
            <div class="error"><?=$error?></div>
        <?php endif; ?>
    </form>

    <div class="footer">
        Authorized access only
    </div>
</div>

</body>
</html>
