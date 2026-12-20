<?php
include 'db.php';

if(!isset($_SESSION["id"])){
    header("Location:login.php");
}

if($_SERVER["REQUEST_METHOD"]==="GET"){
    $id = $_GET["id"];

    $sql = $conn -> prepare("delete from charge_station where id=?;");
    $sql -> bind_param("i",$id);
    if($sql->execute()){
        header("Location:home.php");
    }

}
?>
