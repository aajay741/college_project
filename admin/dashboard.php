<?php
require "../config.php";
if(!isset($_SESSION['uid']) || $_SESSION['role']!='admin'){
    header("Location: ../login.php"); exit;
}
echo "ADMIN DASHBOARD";
