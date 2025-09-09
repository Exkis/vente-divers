<?php
class Database {
    private $conn;

    public function __construct() {
        // Paramètres de connexion à adapter
        $host = "localhost";
        $username = "root";
        $password = "";
        $dbname = "vente";

        // Connexion à la base
        $this->conn = new mysqli($host, $username, $password, $dbname);

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }

        // Définir le jeu de caractères
        $this->conn->set_charset("utf8");
    }

    // -------------------------
    // Requête SQL personnalisée (SELECT, MIN, MAX, JOIN, etc.)
    // Retourne un objet mysqli_result
    public function query($sql) {
        $result = $this->conn->query($sql);
        if (!$result) {
            die("Erreur SQL: " . $this->conn->error . " (Requête: $sql)");
        }
        return $result;
    }

    // -------------------------
    // Récupérer un tableau associatif depuis une table
    // Exemple : $query->select('products', '*', 'WHERE category_id=3 LIMIT 6');
    public function select($table, $columns = "*", $condition = "") {
        $sql = "SELECT $columns FROM $table $condition";
        $result = $this->conn->query($sql);
        if (!$result) {
            die("Erreur SQL: " . $this->conn->error . " (Requête: $sql)");
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // -------------------------
    // Pour les requêtes personnalisées qui retournent un tableau associatif
    // Exemple : SELECT avec JOIN ou fonctions d'agrégation
    public function selectCustom($sql) {
        $result = $this->conn->query($sql);
        if (!$result) {
            die("Erreur SQL: " . $this->conn->error . " (Requête: $sql)");
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // -------------------------
    // Récupérer les articles du panier pour un utilisateur
    public function getCartItems($userId) {
        $userId = intval($userId); // sécurité basique
        $sql = "SELECT c.*, p.name, p.price_current, p.price_old, pi.image_url 
                FROM cart AS c
                JOIN products AS p ON c.product_id = p.id
                LEFT JOIN product_images AS pi ON p.id = pi.product_id
                WHERE c.user_id = $userId";
        return $this->selectCustom($sql);
    }

    // -------------------------
    // Ajouter un article au panier
    public function addToCart($userId, $productId, $quantity = 1) {
        $userId = intval($userId);
        $productId = intval($productId);
        $quantity = intval($quantity);

        $sql = "INSERT INTO cart (user_id, product_id, quantity) 
                VALUES ($userId, $productId, $quantity)
                ON DUPLICATE KEY UPDATE quantity = quantity + $quantity";
        $result = $this->conn->query($sql);
        if (!$result) {
            die("Erreur SQL: " . $this->conn->error);
        }
        return true;
    }

    // -------------------------
    // Fermer la connexion (optionnel)
    public function close() {
        $this->conn->close();
    }
}
?>
