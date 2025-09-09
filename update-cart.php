<?php
session_start();
include './config.php';
$query = new Database();

if(isset($_POST['cart_id']) && isset($_POST['quantity'])) {
    $cart_id = intval($_POST['cart_id']);
    $quantity = intval($_POST['quantity']);
    
    if($quantity < 1) $quantity = 1;

    $query->update('cart', ['number_of_products' => $quantity], "WHERE id = $cart_id");
    echo json_encode(['status'=>'success']);
    exit;
} else {
    echo json_encode(['status'=>'error', 'message'=>'Données manquantes']);
    exit;
}
?>
