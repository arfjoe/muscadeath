<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Détruire la session qui contient les infos user
$_SESSION = [];
session_destroy();

header('Location: forumController.php');
exit();
