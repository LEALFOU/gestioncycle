<?php
class Cycle{
    // attribut
    private $db;
    // constructeur
    public function __construct($conn){
        $this->db = $conn;  
    }
    // creation
    public function create($nom){
        $sql ="INSERT INTO cycle (nom) VALUES (:nom)";
        $req = $this->db->prepare($sql);
        return $req->execute([":nom" => $nom]);
    }
    // liste
    public function lire(){
        $sql = "SELECT * FROM cycle";
        $req = $this->db->query($sql);
        return $req->fetchALL();
    }
    // mise a jour
    public function update(){

    }
    // suppression
    public function delete(){

    }

}
?>
