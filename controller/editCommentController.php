<?php
session_start();

// On inclue les class Controller et Database pour utiliser leurs méthodes
require_once '../model/Database.php';
require_once 'Controller.php';
$control = new Controller();
$bdd = new Database();

if (empty($_POST))
{
    if (!array_key_exists('id', $_GET) OR !ctype_digit($_GET['id']))
    {
        header('Location: forumController.php');
        exit();
    }

    // Récupération d'un commentaire.
    $query = 'SELECT id, content, author, date_comment, user_id, subject_id
    FROM comment
    WHERE id = :id';
    $donnees = $bdd->findOne($query, [':id' => $_GET['id']]);

    if (empty($donnees))
    {
        header('Location: forumController.php');
        exit();
    }

    // On vérifie que le user a bien le droit d'aller sur la page de SON commentaire
    if (!empty($_SESSION) and array_key_exists('user', $_SESSION) and $_SESSION['user']['pseudo'] == $donnees['author'])
    {
        $template = '../view/editCommentView';
        include '../view/layoutView.phtml';
        exit();
    }

    header('Location: forumController.php');
    exit();
}

if (!array_key_exists('commentId', $_POST) OR !ctype_digit($_POST['commentId']))
{
    header('Location: forumController.php');
    exit();
}

// Vérifier l'auteur réel du commentaire avant modification
$query = 'SELECT id, author, subject_id
FROM comment
WHERE id = :id';
$comment = $bdd->findOne($query, [':id' => $_POST['commentId']]);

if (
    empty($comment)
    OR empty($_SESSION)
    OR !array_key_exists('user', $_SESSION)
    OR $_SESSION['user']['pseudo'] != $comment['author']
) {
    header('Location: forumController.php');
    exit();
}

// Edition d'un commentaire.
$query = 'UPDATE comment
SET content = :content,
    date_comment = NOW()
WHERE id = :commentId';

$bdd->executeSql($query, [
    ':content' => htmlentities($_POST['editcomcontent']),
    ':commentId' => $_POST['commentId']
]);

header('Location: commentController.php?id=' . intval($comment['subject_id']));
exit();
