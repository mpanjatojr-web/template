<?php
Flight::render('partials/header', ['categories' => $cats], 'header');
Flight::render('partials/footer', [], 'footer');
Flight::render('home', [], 'contenu');
Flight::render('layout', ['titre' => 'Accueil']);
Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $produits = produits_par_categorie((int) $id);
    page('produits', ['produits' => $produits]);
});
