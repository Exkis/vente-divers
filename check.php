<?php
session_start();
include 'config.php';
$query = new Database();

// Crée un identifiant temporaire pour les invités
if (!isset($_SESSION['id'])) {
    $_SESSION['id'] = "guest_" . session_id();
    $_SESSION['role'] = "guest";
    $_SESSION['loggedin'] = false;
}

// Résumé :
// - Guest → libre (utilise session_id comme identifiant)
// - Utilisateur connecté → pas de login ici, donc tout le monde est invité
?>
