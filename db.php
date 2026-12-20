<?php
$conn = new mysqli("localhost","root","Swayam@160905","user");
if(!$conn){
    echo "Not Connected";
}
session_start();
?>