<?php
session_start();
require_once './config.php';
$query = new Database();

$cartItems = [];
$total_price = 0;

// Vérifier si le panier n'est pas vide
if(!empty($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $product_id => $qty){
        // Récupérer les infos produit depuis la base
        $product = $query->select('products', '*', "WHERE id=$product_id")[0] ?? null;
        if(!$product) continue;

        // Récupérer la première image
        $images = $query->select('product_images', 'image_url', "WHERE product_id={$product['id']} LIMIT 1");
        $img = $images[0]['image_url'] ?? 'default.png';

        $cartItems[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price_current' => $product['price_current'],
            'number_of_products' => $qty,
            'total_price' => $product['price_current'] * $qty,
            'image' => $img
        ];

        $total_price += $product['price_current'] * $qty;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="./src/css/bootstrap.min.css">
    <link rel="stylesheet" href="./src/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="./src/js/jquery-3.3.1.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
<?php include './includes/header.php'; ?>

<section class="shoping-cart spad">
    <div class="container">
        <?php if (!empty($cartItems)) { ?>
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartItems as $item) { ?>
                <tr>
                    <td onclick="showSelectedProduct(<?= $item['id']; ?>)" style="cursor:pointer;">
                        <img src="./src/images/products/<?= htmlspecialchars($item['image']); ?>" style="width:55px;">
                        <?= htmlspecialchars($item['name']); ?>
                    </td>
                    <td>$<?= number_format($item['price_current'], 2); ?></td>
                    <td>
                        <input type="number" class="cart-input" value="<?= $item['number_of_products']; ?>"
                               id="quantity_<?= $item['id']; ?>" data-product-id="<?= $item['id']; ?>"
                               onchange="updateQuantity(<?= $item['id']; ?>)">
                    </td>
                    <td>$<?= number_format($item['total_price'], 2); ?></td>
                    <td>
                        <span onclick="removeCartItem(<?= $item['id']; ?>)" style="cursor:pointer; color:red;">
                            <i class="fas fa-trash-alt"></i>
                        </span>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Selected Product Panel -->
        <div id="selected-product" class="mt-5 p-3 border" style="display:none;">
            <h4>Selected Product</h4>
            <div id="selected-product-content" class="d-flex align-items-center justify-content-between">
                <!-- Contenu injecté dynamiquement -->
            </div>
        </div>

        <!-- Cart Total -->
        <div class="text-end mt-3">
            <h5>Cart Total: $<span id="cart-total"><?= number_format($total_price,2) ?></span></h5>
            <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
        </div>

        <?php } else { ?>
            <p style="text-align:center; font-size:25px;">The cart is still empty.</p>
        <?php } ?>
    </div>
</section>

<?php include './includes/footer.php'; ?>

<script>
// Mettre à jour quantité depuis le tableau
function updateQuantity(itemId){
    let quantity = parseInt(document.getElementById("quantity_" + itemId).value);
    if(quantity < 1){ Swal.fire("Quantity must be at least 1!"); return; }

    $.post('update-cart.php', {item_id:itemId, quantity:quantity}, function(){
        let row = document.getElementById("quantity_" + itemId).closest("tr");
        let price = parseFloat(row.querySelectorAll("td")[1].innerText.replace('$',''));
        row.querySelectorAll("td")[3].innerText = `$${(price*quantity).toFixed(2)}`;
        recalcCartTotal();
        Swal.fire('Quantity Updated!','','success');
    }).fail(()=> Swal.fire('Error!','Failed to update quantity','error'));
}

// Affichage produit sélectionné
function showSelectedProduct(productId){
    let row = document.getElementById("quantity_" + productId).closest("tr");
    let img = row.querySelector("td img").src;
    let name = row.querySelector("td").innerText.trim();
    let price = parseFloat(row.querySelectorAll("td")[1].innerText.replace('$',''));
    let quantity = parseInt(row.querySelector("input").value);
    let totalPrice = price * quantity;

    let contentDiv = document.getElementById("selected-product-content");
    contentDiv.innerHTML = `
        <img src="${img}" style="width:100px; margin-right:20px;">
        <div>
            <h5>${name}</h5>
            <p>Price: $${price.toFixed(2)}</p>
            <p>
                Quantity: 
                <input type="number" id="selected_quantity" value="${quantity}" style="width:60px;">
                <button class="btn btn-sm btn-success" onclick="updateSelectedProduct(${productId}, ${price})">Update</button>
            </p>
            <p>Total: $<span id="selected_total">${totalPrice.toFixed(2)}</span></p>
            <button class="btn btn-sm btn-danger" onclick="removeCartItem(${productId})">Remove from Cart</button>
        </div>
    `;
    document.getElementById("selected-product").style.display = "block";
}

// Mise à jour depuis panel produit sélectionné
function updateSelectedProduct(productId, price){
    let quantity = parseInt(document.getElementById("selected_quantity").value);
    if(quantity<1){ Swal.fire("Quantity must be at least 1!"); return; }

    $.post('update-cart.php',{item_id:productId, quantity:quantity}, function(){
        let row = document.getElementById("quantity_" + productId).closest("tr");
        row.querySelector("input").value = quantity;
        let totalPrice = price*quantity;
        row.querySelectorAll("td")[3].innerText = `$${totalPrice.toFixed(2)}`;
        document.getElementById("selected_total").innerText = totalPrice.toFixed(2);
        recalcCartTotal();
        Swal.fire('Quantity Updated!','','success');
    }).fail(()=> Swal.fire('Error!','Failed to update quantity','error'));
}

// Supprimer produit
function removeCartItem(itemId){
    Swal.fire({
        title:'Do you want to remove this product?',
        icon:'warning',
        showCancelButton:true,
        confirmButtonText:'Yes, remove it!'
    }).then((result)=>{
        if(result.isConfirmed){
            $.get('remove_cart.php',{remove_item:itemId}, function(){
                let row = document.getElementById("quantity_" + itemId).closest("tr");
                row.remove();

                let selectedPanel = document.getElementById("selected-product");
                if(selectedPanel.style.display==='block') selectedPanel.style.display='none';

                recalcCartTotal();
                Swal.fire('Removed!','','success');
            }).fail(()=> Swal.fire('Error!','Failed to remove','error'));
        }
    });
}

// Recalculer total
function recalcCartTotal(){
    let total = 0;
    document.querySelectorAll("tbody tr").forEach(row=>{
        let t=parseFloat(row.querySelectorAll("td")[3].innerText.replace('$',''));
        total += t;
    });
    document.getElementById("cart-total").innerText = total.toFixed(2);
}
</script>

</body>
</html>
