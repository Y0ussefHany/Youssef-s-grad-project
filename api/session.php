<?php
// API: Check current session
require_once __DIR__ . '/../includes/auth.php';

$user = currentUser();

jsonResponse([
    'loggedIn' => $user !== null,
    'user'     => $user
]);
