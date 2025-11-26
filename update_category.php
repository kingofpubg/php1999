<?php
// lấy dữ liệu từ form gửi bằng POST
$id   = $_POST["id"];
$name = $_POST["name"];
$slug = $_POST["slug"];



// kết nối database
$host = "localhost";
$user = "root";
$pwd  = "root";
$db   = "t2507e";

$conn = new mysqli($host, $user, $pwd, $db);
if($conn->connect_error){
    die("Connect database fail!");
}

$sql = "update categories set name='$name', slug='$slug' where id=$id";
$conn->query($sql);
header("Location: /categories.php");