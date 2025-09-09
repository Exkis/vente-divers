<?php
include __DIR__ . '/db.php';
 // ta connexion MySQL, à adapter selon ton projet

$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;

// Vérifier que la catégorie existe
$category = $query->select('categories', '*', "WHERE id = '$category_id'");
if (!$category) {
    header("Location: ./");
    exit;
}
$name = $category[0]['category_name'];
?>

<!DOCTYPE html>
<html lang="eng">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="iMarket Categories">
    <meta name="keywords" content="shop, ecommerce, products">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iMarket - <?php echo htmlspecialchars($name); ?></title>

    <!-- Css Styles -->
    <link rel="stylesheet" href="./src/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="./src/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="./src/css/style.css" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>

    <?php include './includes/header.php'; ?>

    <!-- Product Section Begin -->
    <section class="product spad">
        <div class="container">
            <div class="row">

                <div class="col-lg-9 col-md-7">
                    <div class="product__discount">
                        <div class="section-title product__discount__title">
                            <h2><?php echo htmlspecialchars($name); ?></h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                $products = $query->select('products', '*', "WHERE category_id = '$category_id'");
                foreach ($products as $product):
                    $product_id = $product['id'];
                    $product_name = $product['name'];
                    $price_current = $product['price_current'];
                    $price_old = $product['price_old'];

                    // Récupérer image du produit
                    $images = $query->select('product_images', 'image_url', "WHERE product_id = '$product_id'");
                    $image = $images ? $images[0]['image_url'] : "no-image.jpg";

                    // Récupérer la catégorie du produit
                    $category_name = $query->select('categories', 'category_name', "WHERE id=" . $product['category_id'])[0]['category_name'];
                ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="product__discount__item">
                            <div class="product__discount__item__pic set-bg"
                                data-setbg="./src/images/products/<?php echo $image ?>">
                                <ul class="product__item__pic__hover">
                                    <li><a onclick="addToWishlist(<?php echo $product_id; ?>)"><i class="fa fa-heart"></i></a></li>
                                    <li><a onclick="openProductDetails(<?php echo $product_id; ?>)"><i class="fa fa-retweet"></i></a></li>
                                    <li><a onclick="addToCart(<?php echo $product_id; ?>)"><i class="fa fa-shopping-cart"></i></a></li>
                                </ul>
                            </div>
                            <div class="product__discount__item__text">
                                <span><?php echo htmlspecialchars($category_name); ?></span>
                                <h5><a onclick="openProductDetails(<?php echo $product_id; ?>)"><?php echo htmlspecialchars($product_name); ?></a></h5>
                                <div class="product__item__price">$<?php echo $price_current; ?>
                                    <span>$<?php echo $price_old; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <!-- Product Section End -->

    <?php include './includes/footer.php'; ?>

    <!-- Js Plugins -->
    <script src="./src/js/jquery-3.3.1.min.js"></script>
    <script src="./src/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function addToCart(productId) {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'add_to_cart.php?product_id=' + productId, true);
            xhr.send();

            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Product added to cart!',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => window.location.reload());
                }
            };
        }

        function addToWishlist(productId) {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'add_to_wishlist.php?product_id=' + productId, true);
            xhr.send();

            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Product added to wishlist!',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => window.location.reload());
                }
            };
        }

        function openProductDetails(productId) {
            window.location.href = 'shop-details.php?product_id=' + productId;
        }
    </script>

</body>
</html>
