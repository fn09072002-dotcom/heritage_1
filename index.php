<?php

if (PHP_SAPI === 'cli-server') {
    $chemin = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    $fichier = __DIR__ . $chemin;

    if ($chemin !== '/' && is_file($fichier)) {
        return false;
    }
}

require __DIR__ . '/vendor/autoload.php';

use App\Http\CommandeController;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new CommandeController();
    echo nl2br(htmlspecialchars($controller->enregistrer($_POST)));
} else {
    header('Location: public/formulaire.php');
    exit;
}
