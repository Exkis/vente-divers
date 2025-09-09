<?php
session_start();
include './config.php';
$query = new Database();

// Identifiant visiteur guest
if (!isset($_SESSION['id'])) {
    $_SESSION['id'] = "guest_" . session_id();
}

$user_id = $_SESSION['id'];

if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);

    // Vérifier si le produit est déjà dans la wishlist
    $existing = $query->select('wishes', 'id', "WHERE user_id = '$user_id' AND product_id = $product_id");
    if (!$existing) {
        // Ajouter le produit
        $query->insert('wishes', [
            'user_id' => $user_id,
            'product_id' => $product_id
        ]);
    }
}
?>
