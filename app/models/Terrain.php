<?php

class Terrain {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {

        $stmt = $this->conn->prepare("SELECT * FROM terrains");

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($nom, $emplacement, $prix, $image, $localisation) {

        $stmt = $this->conn->prepare(
            "INSERT INTO terrains (nom, emplacement, prix, image, localisation)
             VALUES (?, ?, ?, ?, ?)"
        );

        return $stmt->execute([
            $nom,
            $emplacement,
            $prix,
            $image,
            $localisation
        ]);
    }

    public function delete($id) {

        $stmt = $this->conn->prepare(
            "DELETE FROM terrains WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}