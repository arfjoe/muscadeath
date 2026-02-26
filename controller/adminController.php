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

    // Affichage des Utilisateurs
    $query = 
        'SELECT id, first_name, last_name, pseudo, DATE_FORMAT(birth_date, \'%d/%m/%Y \') AS date_birth_fr, email, address, zip_code, city
        FROM user 
        ORDER BY id';

        $donnees = $bdd->findAll($query,[]);

    // Ajout d'un Sujet du Mini-Forum.
    if (empty($_POST)) 
    {
        $template = '../view/adminView';
        include '../view/layoutView.phtml';
    }
    else 
    {

    $userPseudo = $_SESSION['user']['pseudo'];
    $userId = $_SESSION['user']['id'];

    //Vérif  de l'envoi de l'admin
    $titlecontrol = $control->htmlControlForm($_POST['title']);
    $subjectcontrol = $control->htmlControlForm($_POST['content']);

        if($titlecontrol != false && $titlecontrol != 1 && $subjectcontrol != false && $subjectcontrol != 1)
        {

            //Insertion d'un nouveau sujet
            $query =
                'INSERT INTO
                        subject
                        (content, author, title, date_subject, user_id)
                VALUES
                    (:content, :author, :title, NOW(), :user_id)';

                // On instencie la class Controller pour vérifier ce que rentre l'admin
                $bdd->executeSql($query, [
                    ':content' => $control->htmlControlForm($_POST['content']),
                    ':author' =>$userPseudo,
                    ':title' => $control->htmlControlForm($_POST['title']),
                    ':user_id' => $userId
                ]);

        header('Location: forumController.php');
        exit();
        }

        // Si la vérif de l'envoi de l'admin est fausse: insertion des messages d'erreurs
        else
        {
            if($titlecontrol == false)
            $er_nomform1 = "Le titre ne peut pas être vide";
        
            if($titlecontrol == 1)
            $er_nomform = "Ne pas utiliser de caractères spéciaux";

            if($subjectcontrol == false)
            $er_nomform2 = "Le sujet ne peut pas être vide";
        
            if($subjectcontrol == 1)
            $er_nomform3 = "Ne pas utiliser de caractères spéciaux";

            $template = '../view/adminView';
            include '../view/layoutView.phtml';
        }
    }
}
else 
{
    header('Location: forumController.php');
}





