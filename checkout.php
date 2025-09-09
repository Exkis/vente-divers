<?php
include 'check.php';

$user_id = $_SESSION['id'];

$cart = $query->executeQuery("SELECT * FROM cart WHERE user_id = '$user_id'");

$price_old_Sum = 0;
$price_current_Sum = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <style>
        body { font-family: Arial; background: #f8f8f8; margin:0; padding:0; }
        .container { width:90%; margin:40px auto; background:#fff; padding:30px; border-radius:8px; box-shadow:0 10px 20px rgba(0,0,0,0.1);}
        h2 { text-align:center; margin-bottom:25px;}
        table { width:100%; border-collapse:collapse; margin-top:25px;}
        th, td { padding:15px; border:1px solid #ddd; }
        th { background:#f1f1f1; color:#7fad39; }
        .price { display:flex; justify-content:space-between; }
        .price del { color:red; }
        .price span { color:#7fad39; font-weight:bold; }
        .total { text-align:right; font-weight:bold; margin-top:25px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Checkout Summary</h2>

    <div class="user-information">
        <h3>Visitor Information</h3>
        <ul>
            <li><strong>Name:</strong> Guest User</li>
            <li><strong>Email:</strong> Not Available</li>
            <li><strong>Phone Number:</strong> Not Available</li>
        </ul>
    </div>

    <div class="cart-summary">
        <h3>Cart Items</h3>
        <table>
            <thead>
                <tr>
                    <th>№</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $index = 0;
                while ($item = $cart->fetch_assoc()) {
                    $index++;
                    $product_id = $item['product_id'];
                    $product = $query->executeQuery("SELECT * FROM products WHERE id = $product_id")->fetch_assoc();

                    $price_old = $product['price_old'];
                    $price_current = $product['price_current'];

                    $price_old_Sum += $price_old * $item['number_of_products'];
                    $price_current_Sum += $price_current * $item['number_of_products'];
                ?>
                <tr>
                    <td><?= $index ?></td>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td>
                        <div class="price">
                            <del>$<?= number_format($price_old,2) ?></del>
                            <span>$<?= number_format($price_current,2) ?></span>
                        </div>
                    </td>
                    <td><?= $item['number_of_products'] ?></td>
                    <td>
                        <div class="price">
                            <del>$<?= number_format($price_old * $item['number_of_products'],2) ?></del>
                            <span>$<?= number_format($price_current * $item['number_of_products'],2) ?></span>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="total">
        <p>Total (Old Price): <del>$<?= number_format($price_old_Sum,2) ?></del></p>
        <p>Total (Current Price): <span>$<?= number_format($price_current_Sum,2) ?></span></p>
    </div>
</div>

</body>
</html>
