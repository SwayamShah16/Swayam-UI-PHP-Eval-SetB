<?php
include 'db.php';

if(!isset($_SESSION["id"])){
    header("Location:login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"]==="GET" && isset($_GET["stname"])){
    $stname = $_GET["stname"];

    $sql = $conn -> prepare("delete from charge_station where stname=? and tid=? limit 1;");
    $sql -> bind_param("si",$stname,$_SESSION["id"]);
    $sql -> execute();
}
header("Location:home.php");
exit();
?>