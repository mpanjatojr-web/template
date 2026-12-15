<?php
// app/models/catalogue.php
function produits_par_categorie(int $id): array
{
    $stmt = Flight::db()->prepare('SELECT * FROM produits WHERE categorie_id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetchAll();
}
