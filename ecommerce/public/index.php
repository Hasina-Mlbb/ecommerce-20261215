<?php
require __DIR__ . '/../vendor/autoload.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function
($pdo) {
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
Flight::route('/', function () {
Flight::render('home', ['titre' => 'Accueil']);
});
Flight::start();

Flight::render('partials/header', ['categories' => $cats], 'header');
Flight::render('partials/footer', [], 'footer');
Flight::render('home', [], 'contenu');
Flight::render('layout', ['titre' => 'Accueil']);

Flight::route('/produit/@id:[0-9]+', function ($id) {

    $produit = fiche_produit($id);

    if (!$produit) {
        Flight::notFound();
        return;
    }

    page('fiche', [
        'produit' => $produit
    ]);

});