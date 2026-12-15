<?php
use app\models\categorie;
function page(string $vue, array $data = []): void
{
    $data['titre'] = $data['titre'] ?? 'Hexashop';

    $categorie=new categorie(Flight::db());
    $allCategorie=$categorie->liste_categorie();
    $data['categories'] = $data['categories'] ?? $allCategorie;

    ob_start();
    Flight::render($vue, $data);
    $htmlVue = ob_get_clean();

    $data['content'] = $htmlVue;
    $data['contenu'] = $htmlVue;

    Flight::render('layout', $data);
}
