<?php
// Quand l'utilisateur clique sur le drapeau français ou anglais,
// ce fichier enregistre son choix dans la session et recharge
// la même page avec la nouvelle langue.

if (isset($_GET['lang']) && in_array($_GET['lang'], ['fr', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
    $params = $_GET;
    unset($params['lang']);
    $redirect = 'index.php' . ($params ? '?' . http_build_query($params) : '');
    header('Location: ' . $redirect);
    exit;
}

if (empty($_SESSION['lang'])) {
    $_SESSION['lang'] = 'fr';
}
