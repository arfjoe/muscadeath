<?php
session_start();

// On vérifie que le user est bien un admin 
if (!empty($_SESSION) and array_key_exists('user', $_SESSION) and $_SESSION['user']['admin'])
{

    // On inclue les class Controller et Database pour utiliser leurs méthodes
    require_once '../model/Database.php';
    require_once 'Controller.php';
    $control = new Controller();
    $bdd = new Database();

    if(empty($_POST))
    {
        if(!array_key_exists('id', $_GET) OR !ctype_digit($_GET['id']))
        {
            header('Location: forumController.php');
            exit();
        }

        // Récupération d'un Sujet.
        $query = 'SELECT id, content, author, title, date_subject, user_id
        FROM subject
        WHERE id = :id';
        $donnees = $bdd->findOne($query, [':id' => $_GET['id']]);

        $template = '../view/editSubjectView';
        include '../view/layoutView.phtml';
    }
    else
    {
        // Edition d'un Sujet.
        $query ='UPDATE subject
        SET content = :content,
            title = :title
        WHERE id = :subjectId';

        // On instencie la class Controller pour vérifier ce que rentre l'utilsateur
        $bdd->executeSql($query, [
            ':content' => htmlentities($_POST['contentSubj']),
            ':title' => htmlentities($_POST['titleSubj']),
            ':subjectId' => $_POST['subjectId']
        ]);

        header("Location: forumController.php");
        exit();

        //Ici messages d'erreurs fait en JS
    }
}