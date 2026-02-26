<?php
session_start();

// Validation de la query string dans l'URL.
if(!array_key_exists('id', $_GET) OR !ctype_digit($_GET['id']))
{
    header('Location: commentController.php');
    exit();
}

    // On inclue les class Controller et Database pour utiliser leurs méthodes
    require_once '../model/Database.php';
    require_once 'Controller.php';
    $control = new Controller();
    $bdd = new Database();

    // Récupération du Sujet
    $query = 'SELECT id, title, author, content 
    FROM subject
    WHERE id = :id';

    $donnees = $bdd->findOne($query,[':id' => $_GET['id']]);

    // Récupération des commentaires
    $query = 'SELECT id, content, author, DATE_FORMAT(date_comment, \'%d/%m/%Y à %Hh%imin\') AS date_comment_com, user_id, subject_id
    FROM comment
    WHERE subject_id = :id 
    ORDER BY date_comment DESC';

    $donnees2 = $bdd->findAll($query,[':id' => $_GET['id']]);

    // Ajout d'un Commentaire du Mini-Forum.
    if (empty($_POST)) 
    {
        $template = '../view/commentView';
        include '../view/layoutView.phtml';
    }
    else 
    {
    if (empty($_SESSION) OR !array_key_exists('user', $_SESSION))
    {
        header('Location: commentController.php?id=' . intval($_GET['id']));
        exit();
    }

    $userPseudo = $_SESSION['user']['pseudo'];
    $userId = $_SESSION['user']['id'];
    $subjectId = $_GET['id'];

    //Vérif  de l'envoi de l'utilisateur
    $commentcontrol = $control->htmlControlForm($_POST['content']);

        if($commentcontrol != false && $commentcontrol != 1)
        {
            //Insertion d'un commentaire sur le sujet en question
            $query =
                'INSERT INTO
                        comment
                        (content, author, date_comment, user_id, subject_id)
                VALUES
                    (:content, :author, NOW(), :user_id, :subject_id)';

                // On instencie la class Controller pour vérifier ce que rentre l'utilsateur
                $bdd->executeSql($query, [
                    ':content' => $control->htmlControlForm($_POST['content']),
                    ':author' =>$userPseudo,
                    ':user_id' => $userId,
                    ':subject_id' => $subjectId
                ]);

        $header= $_GET['id'];
        header("Location: commentController.php?id=$header");
        exit();
        }

        // Si la vérif de l'envoi de l'utilisateur est fausse: insertion des messages d'erreurs
        else
        {
            if($commentcontrol == 1)
            $er_nomform = "Ne pas utiliser de caractères spéciaux";
        
            if($commentcontrol == false)
            $er_nomform1 = "Le commentaire ne peut pas être vide";

            $template = '../view/commentView';
            include '../view/layoutView.phtml';
        }
    }    

