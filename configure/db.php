<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "library_db";

$conn = mysqli_connect($host,$user,$pass,$dbname);

if(!$conn){
    die("Database Connection Failed");
}
?>