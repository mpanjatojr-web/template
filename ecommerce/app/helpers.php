<?php

function page(string $vue, array $data = []): void
{
    $data['titre'] = $data['titre'] ?? 'Hexashop';

    ob_start();
    Flight::render($vue, $data);
    $htmlVue = ob_get_clean();

    $data['content'] = $htmlVue;
    $data['contenu'] = $htmlVue;

    Flight::render('layout', $data);
}
