<?php
class Cycle {
    private $db;
    
    public function __construct($conn) {
        $this->db = $conn;  
    }
    
    public function create($nom) {
        $sql = "INSERT INTO cycle (nom) VALUES (:nom)";
        $req = $this->db->prepare($sql);
        return $req->execute([":nom" => $nom]);
    }
    
    public function lire() {
        $sql = "SELECT * FROM cycle ORDER BY id";
        $req = $this->db->query($sql);
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM cycle WHERE id = :id";
        $req = $this->db->prepare($sql);
        $req->execute([":id" => $id]);
        return $req->fetch(PDO::FETCH_ASSOC);
    }
    
    public function update($id, $nom) {
        $sql = "UPDATE cycle SET nom = :nom WHERE id = :id";
        $req = $this->db->prepare($sql);
        return $req->execute([
            ":nom" => $nom,
            ":id" => $id
        ]);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM cycle WHERE id = :id";
        $req = $this->db->prepare($sql);
        return $req->execute([":id" => $id]);
    }
}
?>