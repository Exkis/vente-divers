<?php
session_start();
include './config.php';
$query = new Database();

// Créer un identifiant pour les guests si non connecté
if (!isset($_SESSION['id'])) {
    $_SESSION['id'] = "guest_" . session_id();
}

$user_id = $_SESSION['id'];

// Récupérer les articles du panier
$cartItems = $query->select('cart', '*', "WHERE user_id = '$user_id'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>iMarket | Cart</title>
<link rel="stylesheet" href="./src/css/bootstrap.min.css">
<link rel="stylesheet" href="./src/css/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="./src/js/jquery-3.3.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php include './includes/header.php'; ?>

<section class="cart spad">
    <div class="container">
        <h2>Votre Panier</h2>
        <?php if ($cartItems): ?>
            <table class="table table-bordered" id="cart-table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grandTotal = 0;
                    foreach ($cartItems as $item):
                        $product_id = $item['product_id'];
                        $quantity = $item['number_of_products'];
                        $product = $query->select('products', '*', "WHERE id = $product_id")[0];
                        $price = $product['price_current'];
                        $image_row = $query->select('product_images', 'image_url', "WHERE product_id = $product_id");
                        $image = $image_row ? $image_row[0]['image_url'] : 'default.png';
                        $total = $price * $quantity;
                        $grandTotal += $total;
                    ?>
                        <tr data-cart-id="<?php echo $item['id']; ?>">
                            <td>
                                <img src="./src/images/products/<?php echo $image; ?>" width="50" alt="">
                                <?php echo $product['name']; ?>
                            </td>
                            <td class="price"><?php echo number_format($price,2); ?></td>
                            <td>
                                <input type="number" class="quantity-input" value="<?php echo $quantity; ?>" min="1" style="width:60px">
                            </td>
                            <td class="line-total"><?php echo number_format($total,2); ?></td>
                            <td>
                                <button class="btn btn-danger btn-sm remove-btn">Supprimer</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Total Général:</strong></td>
                        <td colspan="2" id="grand-total"><strong><?php echo number_format($grandTotal,2); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        <?php else: ?>
            <p>Votre panier est vide.</p>
        <?php endif; ?>
    </div>
</section>

<script>
function updateGrandTotal() {
    let grandTotal = 0;
    $('#cart-table tbody tr').each(function() {
        let lineTotal = parseFloat($(this).find('.line-total').text());
        grandTotal += lineTotal;
    });
    $('#grand-total').text(grandTotal.toFixed(2));
}

$(document).ready(function() {

    // Modifier la quantité
    $('.quantity-input').on('change', function() {
        let row = $(this).closest('tr');
        let cartId = row.data('cart-id');
        let quantity = parseInt($(this).val());
        if (quantity < 1) quantity = 1;

        $.post('update_cart.php', {cart_id: cartId, quantity: quantity}, function(response){
            let res = JSON.parse(response);
            if(res.status === 'success') {
                let price = parseFloat(row.find('.price').text());
                let total = price * quantity;
                row.find('.line-total').text(total.toFixed(2));
                updateGrandTotal();
            } else {
                Swal.fire('Erreur', res.message, 'error');
            }
        });
    });

    // Supprimer un produit
    $('.remove-btn').on('click', function() {
        let row = $(this).closest('tr');
        let cartId = row.data('cart-id');

        $.get('remove_from_cart.php', {cart_id: cartId}, function(response){
            row.remove();
            updateGrandTotal();
            Swal.fire({
                icon: 'success',
                title: 'Produit supprimé',
                showConfirmButton: false,
                timer: 1500
            });
        });
    });

});
</script>

</body>
</html>
