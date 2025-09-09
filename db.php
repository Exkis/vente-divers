<?php
// db.php
// Connexion à la base de données avec PDO
$host = 'localhost';
$dbname = 'vente';   // Nom de ta base de données
$username = 'root';  // Nom d'utilisateur MySQL
$password = '';      // Mot de passe MySQL (vide si par défaut XAMPP)

// Gestion des erreurs PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Classe simple pour exécuter des requêtes
class Query {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Méthode select
    public function select($table, $fields = '*', $condition = '') {
        $sql = "SELECT $fields FROM $table $condition";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Méthode insert
    public function insert($table, $data) {
        $fields = implode(',', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO $table ($fields) VALUES ($placeholders)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    // Méthode update
    public function update($table, $data, $condition) {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "$key = :$key";
        }
        $set = implode(', ', $set);
        $sql = "UPDATE $table SET $set $condition";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    // Méthode delete
    public function delete($table, $condition) {
        $sql = "DELETE FROM $table $condition";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute();
    }
}

// Crée l'objet $query pour l'utiliser dans tes fichiers
$query = new Query($pdo);
