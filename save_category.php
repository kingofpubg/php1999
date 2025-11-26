<?php
// nhận data từ form
    $name = $_POST["name"];
    $slug = $_POST["slug"];

// tạo thành sql và lưu vào đó

$host = "localhost";
$user = "root";
$pwd = "root";
$db = "t2507e";
// b1. kết nối db
$conn = new mysqli($host,$user,$pwd,$db);
if($conn->connect_error){
    die("Connect database fail!");
}

// xử lý upload file 
$file = $_FILES["icon"];
$accepted = true; // kiểm tra đảm bảo phải là loại ảnh cho phép
if(getimagesize($file["tmp_name"]) == false){
    // đây không phải file ảnh
    $accepted = false;
    echo "File is not an image. Vui lòng tải lên file ảnh!";
}
// kiểm tra đuôi file
$allowedTypes = ["jpg","jpeg","png","gif"];
$extFile = pathinfo($file["name"], PATHINFO_EXTENSION);
$extFile = strtolower($extFile);// chuyển về chữ thường
if(!in_array($extFile, $allowedTypes)){
    $accepted = false;
    echo "Chỉ chấp nhận file ảnh có đuôi: jpg, jpeg, png, gif";
}
// giới hạn dung lượng 5mb
if($file["size"] > 5*1024*1024){
    $accepted = false;
    echo "Chỉ chấp nhận file ảnh có dung lượng dưới 5MB";
}


$fileName = bin2hex(random_bytes(16)).".$extFile"; 


if( $accepted){
    // tạo thư mục lưu ảnh
    $year = date("Y");
    $month = date("m");
    $path = "uploads/$year/$month/";
    if(!is_dir($path)){
        mkdir($path, 644, true);
    }
    $targetFile = 'uploads/'.$fileName;
    move_uploaded_file($file["tmp_name"], $targetFile);
}else{
    die("Lỗi upload file không đúng. Vui lòng thử lại!");
}


// end upload file

$sql = "insert into categories(name,slug) values('$name','$slug','$targetFile')";
$conn->query($sql);

// sau khi lưu vào db xong quay về trang danh sách
header("Location: /categories.php");