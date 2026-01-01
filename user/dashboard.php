<?php
require "../config.php";

if(!isset($_SESSION['uid']) || $_SESSION['role']!='user'){
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    box-sizing:border-box;
    font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;
}
body{
    margin:0;
    background:#f3f4f6;
}

/* ===== DESKTOP SIDEBAR ===== */
.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:240px;
    height:100%;
    background:#232f3e;
    color:#fff;
    padding-top:20px;
}
.sidebar a{
    display:block;
    padding:14px 20px;
    color:#fff;
    text-decoration:none;
    font-size:15px;
}
.sidebar a:hover{
    background:#37475a;
}

/* ===== CONTENT ===== */
.content{
    margin-left:240px;
    padding:20px;
}

/* ===== MOBILE BOTTOM NAV ===== */
.bottom-nav{
    display:none;
    position:fixed;
    bottom:0;
    left:0;
    right:0;
    height:56px;
    background:#fff;
    border-top:1px solid #ddd;
    z-index:1000;
}
.bottom-nav a{
    flex:1;
    text-align:center;
    text-decoration:none;
    color:#111;
    font-size:12px;
    padding-top:6px;
}
.bottom-nav span{
    display:block;
    font-size:20px;
}

/* ===== MOBILE ONLY ===== */
@media(max-width:768px){
    .sidebar{
        display:none;
    }
    .content{
        margin-left:0;
        padding-bottom:70px;
    }
    .bottom-nav{
        display:flex;
    }
}

.card{
    background:#fff;
    padding:20px;
    border-radius:6px;
    box-shadow:0 4px 10px rgba(0,0,0,.08);
}
</style>
</head>

<body>

<!-- DESKTOP SIDEBAR -->
<div class="sidebar">
    <a href="dashboard.php">Dashboard</a>
    <a href="register.php">Register</a>
    <a href="history.php">History</a>
    <a href="../logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="card">
        <h2>User Dashboard</h2>
        <p>This layout is correct:
           Desktop = sidebar.
           Mobile = bottom navigation.
        </p>
    </div>
</div>

<!-- MOBILE BOTTOM NAV -->
<div class="bottom-nav">
    <a href="dashboard.php"><span>🏠</span>Dashboard</a>
    <a href="register.php"><span>➕</span>Register</a>
    <a href="history.php"><span>📜</span>History</a>
    <a href="../logout.php"><span>⏻</span>Logout</a>
</div>

</body>
</html>
