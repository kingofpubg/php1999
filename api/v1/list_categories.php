<?php
require_once("utils/db.php");
require_once("utils/helpers.php");


$sql = "select * from categories;";
$data = query($sql);



// echo json_encode($data);  //  json

sendJsonResponse($data); // không truyền status thì tự nhận là 200 




   
