<?php
require_once 'db_connect.php';

class ProduitModel {
    private $conn;

    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    // CREATE : Ajouter un nouveau produit
    public function create($nom, $description, $prix, $stock, $image_url) {
        $sql = "INSERT INTO produits (nom_produit, description, prix, stock, image_url) VALUES (?, ?, ?, ?, ?)";
        
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("ssdis", $nom, $description, $prix, $stock, $image_url);
            
            if ($stmt->execute()) {
                return true; // Création réussie
            } else {
                return false; // Échec de l'exécution
            }
            $stmt->close();
        }
        return false;
    }

    // READ (Single) : Lire un produit spécifique
    public function readOne($id) {
        $sql = "SELECT * FROM produits WHERE id = ?";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("i", $id); // "i" pour integer
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows == 1) {
                return $result->fetch_assoc(); // Retourne un tableau associatif du produit
            } else {
                return null; // Produit non trouvé
            }
            $stmt->close();
        }
        return null;
    }

    // READ (All) : Lire tous les produits
    public function readAll() {
        $sql = "SELECT * FROM produits ORDER BY id DESC";
        $result = $this->conn->query($sql);
        
        $produits = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $produits[] = $row;
            }
        }
        return $produits; // Retourne un tableau de tous les produits
    }

    // UPDATE : Mettre à jour un produit existant
    public function update($id, $nom, $description, $prix, $stock, $image_url) {
        $sql = "UPDATE produits SET nom_produit=?, description=?, prix=?, stock=?, image_url=? WHERE id=?";
        
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("ssdisi", $nom, $description, $prix, $stock, $image_url, $id);
            
            if ($stmt->execute()) {
                return true;
            }
            $stmt->close();
        }
        return false;
    }

    // DELETE : Supprimer un produit
    public function delete($id) {
        $sql = "DELETE FROM produits WHERE id = ?";
        
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("i", $id); // "i" pour integer
            
            if ($stmt->execute()) {
                return true;
            }
            $stmt->close();
        }
        return false;
    }
}

// Initialisation du modèle (à faire une seule fois)
global $pdo;
$produit_model = new ProduitModel($pdo);

?>