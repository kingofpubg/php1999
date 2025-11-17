<?php
$list = [
    [
        "id"=>1,
        "name"=>"Iphone 17 pro max 2TB",
        "price"=>4000,
        "qty"=>10,
        "image"=>"images/ip17.jpg"
    ],

    [
        "id"=>2,
        "name"=>"Iphone 16 pro max 2TB",
        "price"=>3000,
        "qty"=>8,
        "image"=>"images/ip16.jpg"
    ],

    [
        "id"=>3,
        "name"=>"Iphone 15 pro max 2TB",
        "price"=>2000,
        "qty"=>5,
        "image"=>"images/ip15.webp"
    ],

    [
        "id"=>4,
        "name"=>"Iphone 14 pro max 2TB",
        "price"=>1000,
        "qty"=>3,
        "image"=>"images/ip14.jpg"
    ],

];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Danh sách Iphone </title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/list.css">
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">Danh sách iPhone</h1>

        <?php foreach($list as $product): ?>
            <div class="product">
                <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                <div class="product-info">
                    <h2><?php echo $product['name']; ?></h2>
                    <p class="price">Giá: $<?php echo number_format($product['price'], 2); ?></p>
                    <p>Số lượng còn: <?php echo $product['qty']; ?></p>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
        
</body>
</html>