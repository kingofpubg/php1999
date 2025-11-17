<?php
$product = [
    "name" => "Iphone 17 pro max 2TB",
    "price" => 4000,
    "qty" => 10
];
//echo $product["name"]."<br>";
//echo $product["price"]."<br>";
//echo $product["qty"]."<br>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo</title>
    

    <link rel="stylesheet" href="css/demo.css">

    <?php include("html/style.php"); ?>

</head>
<body>
    <div class="container py-5">
    <h1 class="text-center mb-5 fw-bold text-primary">Chi tiết sản phẩm</h1>

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm border-0 rounded-4">
                <img src="<?php echo $product['image']="images/ip17.jpg"; ?>" class="card-img-top rounded-top-4" alt="<?php echo $product['name']; ?>">
                <div class="card-body text-center">
                    <h5 class="card-title fw-semibold mb-3"><?php echo $product['name']; ?></h5>
                    <p class="price">$<?php echo number_format($product['price'], 2); ?></p>
                    <p class="text-muted">Số lượng còn: <?php echo $product['qty']; ?></p>
                    <button class="btn btn-buy text-white w-100 mt-2">
                        <i class="fa-solid fa-cart-shopping me-2"></i>Mua ngay
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>