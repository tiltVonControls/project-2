<?php
$host = "localhost";
$user = "root";
$pass = "root";
$db = "accommodation";
$dsn = "mysql:host=$host;dbname=$db";
$pdo = new PDO($dsn, $user, $pass);
if($pdo){
    //echo "connected to db";
} else{
    echo "Not connected!";
}
?>