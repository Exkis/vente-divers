<?php 
include 'check.php'; // guest user automatiquement géré

// Récupération et validation de l'ID du produit
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

if ($product_id <= 0) {
    header("Location: ./");
    exit;
}

// Récupération des données du produit depuis la base
$product_data = $query->select('products', '*', 'WHERE id = ' . $product_id);

if (!$product_data) {
    header("Location: ./");
    exit;
}

$product = $product_data[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product | <?= htmlspecialchars($product['name']); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./src/css/bootstrap.min.css">
    <link rel="stylesheet" href="./src/css/font-awesome.min.css">
    <link rel="stylesheet" href="./src/css/elegant-icons.css">
    <link rel="stylesheet" href="./src/css/nice-select.css">
    <link rel="stylesheet" href="./src/css/jquery-ui.min.css">
    <link rel="stylesheet" href="./src/css/owl.carousel.min.css">
    <link rel="stylesheet" href="./src/css/slicknav.min.css">
    <link rel="stylesheet" href="./src/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>
    <?php include './includes/header.php'; ?>

    <section class="product-details spad">
        <div class="container">
            <div class="row">
                <!-- Images -->
                <div class="col-lg-6 col-md-6">
                    <div class="product__details__pic">
                        <?php
                        // Récupération des images du produit
                        $image_rows = $query->select('product_images', '*', 'WHERE product_id = ' . $product_id);
                        $image_urls = [];
                        foreach ($image_rows as $row) {
                            $image_urls[] = $row['image_url'];
                        }

                        // Image principale
                        if (!empty($image_urls)) {
                            echo '<div class="product__details__pic__item">';
                            echo '<img class="product__details__pic__item--large" src="./src/images/products/' . htmlspecialchars($image_urls[0]) . '" alt="">';
                            echo '</div>';
                        }
                        ?>

                        <!-- Slider des miniatures -->
                        <div class="product__details__pic__slider owl-carousel">
                            <?php foreach ($image_urls as $url): ?>
                                <img data-imgbigurl="./src/images/products/<?= htmlspecialchars($url) ?>" src="./src/images/products/<?= htmlspecialchars($url) ?>" alt="">
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Infos produit -->
                <div class="col-lg-6 col-md-6">
                    <div class="product__details__text">
                        <h3><?= htmlspecialchars($product['name']); ?></h3>
                        <div class="product-price">
                            <div class="product__item__price">$<?= $product['price_current'] ?> <span>$<?= $product['price_old'] ?></span></div>
                        </div>
                        <p><b>Détails produits:</b> <span style="white-space: pre-wrap;"><?= htmlspecialchars($product['description']); ?></span></p>

                        <div class="product__details__quantity">
                            <div class="quantity">
                                <div class="pro-qty">
                                    <input type="text" value="1">
                                </div>
                            </div>
                        </div>

                        <a onclick="addToCart(<?= $product_id ?>, document.querySelector('.pro-qty input').value)" class="primary-btn" style="color:white;">Add to Cart</a>
                        <a onclick="addToWishlist(<?= $product_id ?>)" class="heart-icon"><i class="fas fa-heart"></i></a>

                        <ul>
                            <li><b>Category</b> <span><?= $query->select('categories', 'category_name', 'WHERE id=' . $product['category_id'])[0]['category_name'] ?></span></li>
                            <li><b>Rating</b> <span><?= $product['rating'] ?></span></li>
                            <li><b>Quantity</b> <span><?= $product['quantity'] ?></span></li>
                            <li>
                                <b>Number of sales</b> 
                                <?php
                                $total_sales_row = $query->select('cart', 'SUM(number_of_products) AS total_sales', 'WHERE product_id = ' . $product_id);
                                $total_sales = $total_sales_row[0]['total_sales'] ?? 0;
                                echo $total_sales;
                                ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="related-product">
        <div class="container">
            <div class="row">
                <div class="col-lg-12"><div class="section-title related__product__title"><h2>Produits associés</h2></div></div>
            </div>
            <div class="row">
                <?php
                $related = $query->select('products', '*', "WHERE category_id = '" . $product['category_id'] . "' LIMIT 8");
                foreach ($related as $prod):
                    $image_row = $query->select('product_images', 'image_url', "WHERE product_id = {$prod['id']} LIMIT 1");
                    $image = $image_row[0]['image_url'] ?? 'default.png';
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="product__discount__item">
                        <div class="product__discount__item__pic set-bg" data-setbg="./src/images/products/<?= htmlspecialchars($image) ?>">
                            <ul class="product__item__pic__hover">
                                <li><a onclick="addToWishlist(<?= $prod['id'] ?>)"><i class="fa fa-heart"></i></a></li>
                                <li><a onclick="openProductDetails(<?= $prod['id'] ?>)"><i class="fa fa-retweet"></i></a></li>
                                <li><a onclick="addToCart(<?= $prod['id'] ?>,1)"><i class="fa fa-shopping-cart"></i></a></li>
                            </ul>
                        </div>
                        <div class="product__discount__item__text">
                            <span><?= $query->select('categories','category_name','WHERE id='.$prod['category_id'])[0]['category_name'] ?></span>
                            <h5><a onclick="openProductDetails(<?= $prod['id'] ?>)"><?= $prod['name'] ?></a></h5>
                            <div class="product__item__price">$<?= $prod['price_current'] ?><span>$<?= $prod['price_old'] ?></span></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include './includes/footer.php'; ?>

    <script src="./src/js/jquery-3.3.1.min.js"></script>
    <script src="./src/js/bootstrap.min.js"></script>
    <script src="./src/js/jquery.nice-select.min.js"></script>
    <script src="./src/js/jquery-ui.min.js"></script>
    <script src="./src/js/jquery.slicknav.js"></script>
    <script src="./src/js/mixitup.min.js"></script>
    <script src="./src/js/owl.carousel.min.js"></script>
    <script src="./src/js/main.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <script>
        function addToCart(productId, quantity) {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'add_to_cart.php?product_id=' + productId + '&quantity=' + quantity, true);
            xhr.send();
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    Swal.fire({icon:'success', title:'Product added to cart!', showConfirmButton:false, timer:1500}).then(()=>{window.location.reload();});
                }
            };
        }
        function addToWishlist(productId) {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'add_to_wishlist.php?product_id=' + productId, true);
            xhr.send();
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    Swal.fire({icon:'success', title:'Product added to wishlist!', showConfirmButton:false, timer:1500});
                }
            };
        }
        function openProductDetails(productId) {
            window.location.href = 'shop-details.php?product_id=' + productId;
        }
    </script>
</body>
</html>
