<?php
// Connexion à la base de données
include './config.php';
$query = new Database();

// Vérifier si une catégorie est sélectionnée via GET
$selected_category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Ogani Template">
    <meta name="keywords" content="Ogani, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iMarket | Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./src/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="./src/css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="./src/css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="./src/css/style.css" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>

<?php include './includes/header.php'; ?>

<section class="product spad">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 col-md-5">
                <div class="sidebar">
                    <!-- Categories -->
                    <div class="sidebar__item">
                        <h4>Catégories</h4>
                        <ul>
                            <?php
                            $categories = $query->select('categories', '*');
                            foreach ($categories as $category): ?>
                                <li>
                                    <a href="?category=<?php echo $category['id']; ?>">
                                        <?php echo $category['category_name']; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Price filter -->
                    <div class="sidebar__item">
                        <h4>Prix</h4>
                        <?php
                        $result = $query->query("SELECT MIN(price_current) AS min_price, MAX(price_current) AS max_price FROM products");
                        $row = $result->fetch_assoc();
                        $min_price = $row['min_price'];
                        $max_price = $row['max_price'];
                        ?>
                        <div class="price-range-wrap">
                            <div class="price-range ui-slider ui-corner-all ui-slider-horizontal ui-widget ui-widget-content"
                                 data-min="<?php echo $min_price; ?>" data-max="<?php echo $max_price; ?>">
                                <div class="ui-slider-range ui-corner-all ui-widget-header"></div>
                                <span tabindex="0" class="ui-slider-handle ui-corner-all ui-state-default"></span>
                                <span tabindex="0" class="ui-slider-handle ui-corner-all ui-state-default"></span>
                            </div>
                            <div class="range-slider">
                                <div class="price-input">
                                    <input type="text" id="minamount" value="<?php echo $min_price; ?>">
                                    <input type="text" id="maxamount" value="<?php echo $max_price; ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products -->
            <div class="col-lg-9 col-md-7">
                <?php
                if ($selected_category_id) {
                    // Affiche uniquement la catégorie sélectionnée
                    $categories_to_display = $query->select('categories', '*', "WHERE id = $selected_category_id");
                } else {
                    // Affiche les 3 premières catégories
                    $categories_to_display = $query->select('categories', '*', "LIMIT 3");
                }

                foreach ($categories_to_display as $category): ?>
                    <div class="product__discount">
                        <div class="section-title product__discount__title">
                            <h2><?php echo $category['category_name']; ?></h2>
                        </div>
                        <div class="row">
                            <div class="product__discount__slider owl-carousel">
                                <?php
                                $products = $query->select('products', '*', 'WHERE category_id = ' . $category['id'] . ' LIMIT 6');
                                foreach ($products as $product):
                                    $product_name = $product['name'];
                                    $price_current = $product['price_current'];
                                    $price_old = $product['price_old'];
                                    $product_id = $product['id'];
                                    $image_row = $query->select('product_images', 'image_url', "WHERE product_id = '$product_id'");
                                    $image = $image_row ? $image_row[0]['image_url'] : 'default.png';
                                    ?>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="product__discount__item">
                                            <div class="product__discount__item__pic set-bg" data-setbg="./src/images/products/<?php echo $image; ?>">
                                                <ul class="product__item__pic__hover">
                                                    <li><a onclick="addToWishlist(<?php echo $product_id; ?>)"><i class="fa fa-heart"></i></a></li>
                                                    <li><a onclick="openProductDetails(<?php echo $product_id; ?>)"><i class="fa fa-retweet"></i></a></li>
                                                    <li><a onclick="addToCart(<?php echo $product_id; ?>)"><i class="fa fa-shopping-cart"></i></a></li>
                                                </ul>
                                            </div>
                                            <div class="product__discount__item__text">
                                                <span><?php echo $category['category_name']; ?></span>
                                                <h5><a onclick="openProductDetails(<?php echo $product_id; ?>)"><?php echo $product_name; ?></a></h5>
                                                <div class="product__item__price">$<?php echo $price_current; ?>
                                                    <span>$<?php echo $price_old; ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</section>

<?php include './includes/footer.php'; ?>

<script src="./src/js/jquery-3.3.1.min.js"></script>
<script src="./src/js/bootstrap.min.js"></script>
<script src="./src/js/jquery-ui.min.js"></script>
<script src="./src/js/owl.carousel.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Afficher les images set-bg
    $(".set-bg").each(function() {
        var bg = $(this).data("setbg");
        $(this).css("background-image", "url(" + bg + ")");
    });

   // Initialiser Owl Carousel
$(".owl-carousel").owlCarousel({
    loop: true,
    margin: 10,
    nav: true,
    autoplay: true,           // <- active le défilement automatique
    autoplayTimeout: 3000,    // <- temps entre chaque slide en ms (ici 3s)
    autoplayHoverPause: true, // <- met en pause au survol
    responsive: {
        0: { items: 1 },
        600: { items: 2 },
        1000: { items: 3 }
    }
});


    // Price slider
    $(".price-range").slider({
        range: true,
        min: parseInt($(".price-range").data("min")),
        max: parseInt($(".price-range").data("max")),
        values: [parseInt($("#minamount").val()), parseInt($("#maxamount").val())],
        slide: function(event, ui) {
            $("#minamount").val(ui.values[0]);
            $("#maxamount").val(ui.values[1]);
        }
    });
});

function addToCart(productId) {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'add_to_cart.php?product_id=' + productId, true);
    xhr.send();
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            Swal.fire({icon:'success',title:'Product added to cart!',showConfirmButton:false,timer:1500})
                .then(()=>{window.location.reload();});
        }
    };
}

function addToWishlist(productId) {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'add_to_wishlist.php?product_id=' + productId, true);
    xhr.send();
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            Swal.fire({icon:'success',title:'Product added to wishlist!',showConfirmButton:false,timer:1500})
                .then(()=>{window.location.reload();});
        }
    };
}

function openProductDetails(productId) {
    window.location.href = 'shop-details.php?product_id=' + productId;
}
</script>

</body>
</html>
