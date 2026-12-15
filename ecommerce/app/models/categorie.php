<?php
namespace app\models;
use PDO;
class categorie{
    public function __construct(private PDO $db){
    }

    public function liste_categorie(): array {
        $sql="select * from categorie";
        return $this->db->query($sql)->fetchAll();
    }
}