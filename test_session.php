<?php
// Fichier de test UNIQUEMENT — à supprimer en production

require_once __DIR__ . '/config/config.php';

$_SESSION['user_id']    = 1;
$_SESSION['user_name']  = 'Administrateur';
$_SESSION['user_email'] = 'admin@fuelmind.local';
$_SESSION['user_role']  = 'admin';
$_SESSION['user_label'] = 'Administrateur';
$_SESSION['user_avatar']= null;
$_SESSION['logged_at']  = time();
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

redirect('index.php?page=dashboard');