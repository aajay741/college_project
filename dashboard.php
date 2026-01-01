<?php
require "config.php";

if(!isset($_SESSION['uid'])){
    header("Location: login.php"); exit;
}

if($_SESSION['role']=="admin")  header("Location: admin/dashboard.php");
if($_SESSION['role']=="staff")  header("Location: staff/dashboard.php");
if($_SESSION['role']=="user")   header("Location: user/dashboard.php");
exit;
