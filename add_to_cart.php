<?php
session_start();

// Créer le panier dans la session si inexistant
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);

    // Ajouter ou incrémenter le produit dans le panier
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }

    echo "success";
}
