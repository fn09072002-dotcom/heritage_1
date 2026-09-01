<?php

// Garde-fou pour le serveur PHP intégré : sert uniquement les vrais fichiers
// statiques (CSS, JS, images...) directement. Les fichiers .php passent
// toujours par ce routeur, y compris index.php lui-même.
if (PHP_SAPI === 'cli-server') {
    $chemin = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    $fichier = __DIR__ . $chemin;

    $estFichierStatique = $chemin !== '/'
        && is_file($fichier)
        && pathinfo($fichier, PATHINFO_EXTENSION) !== 'php';

    if ($estFichierStatique) {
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
