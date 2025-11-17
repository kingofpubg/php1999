<?php
// code php here

// variable - data type

$x;
$x = 10; // number
$x= " xin chào ";
$y = 20;
if($y>10){
    // A
}elseif($y>5){
    //B
}elseif($y>0){
    //c
}else{
    //d
}

for($i=0;$i<10;$i++){

}

$arr = [];
$arr[] = 1;
$arr[] = "hello; ";
$arr[] = true;

$student = [];
$student["name"] = "Vẫn Y Nguyên";
$student["age"] = 19;
$student["address"] = "Sao Hỏa; ";


echo $student["name"]." - ".$student["age"]." - ".$student["address"];

$product = [
    "name" => "Iphone 17 pro max 2TB",
    "price" => 4000,
    "qty" => 10
];
echo $product["name"]." - ".$product["price"]." - ".$product["qty"];

 foreach($arr as $item){
    echo $item; //arr[i]
 }

 foreach($product as $key => $item){
    echo $key." = ".$item;
 }

 function total($a,$b){
    echo $a + $b;
    // return $a + $b;
 }

 total(10,20);
