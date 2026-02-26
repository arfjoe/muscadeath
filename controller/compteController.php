<?php
    session_start();

    // On inclue les class Controller et Database pour utiliser leurs méthodes
    require_once '../model/Database.php';
    require_once 'Controller.php';
    $db = new Database();
    $control = new Controller();

    if(!array_key_exists('id', $_GET) OR !ctype_digit($_GET['id']))
    {
        header('Location: forumController.php');
        exit();
    }

    $requestedUserId = (int) $_GET['id'];

    // Récupération d'un compte.
    $query = 'SELECT id, first_name, last_name, pseudo, email, address, zip_code, city
    FROM user
    WHERE id = :id';
    $donnees = $db->findOne($query, [':id' => $requestedUserId]);

    if (empty($donnees))
    {
        header('Location: forumController.php');
        exit();
    }

// On vérifie que le user a bien le droit d'aller sur la page du compte
if (!empty($_SESSION) and array_key_exists('user', $_SESSION) and (int)$_SESSION['user']['id'] === $requestedUserId)
{
    if(empty($_POST))
    {
        include "../view/compteView.phtml";
    }
    
    else
    {
        // Vérifier si l'email existe déjà en bdd
        $query =
        'SELECT id, first_name, last_name, pseudo, birth_date, email, password, address, zip_code,  city
        FROM user
        WHERE email = :email';
        $user = $db->findOne($query, [
            ':email' => $_POST['email']
        ]);
        if($_SESSION['user']['email']==$_POST["email"])
        {
            
        }  
        // Si il y a déjà un email dans la bdd 
        elseif(!empty($user))
        {
            $error = "Il y a déjà un compte associé à cette adresse email";
            include '../view/compteView.phtml';
            return $error;
        }

        // Vérifier si le pseudo existe déjà en bdd
        $query =
        'SELECT id, first_name, last_name, pseudo, birth_date, email, password, address, zip_code,  city
        FROM user
        WHERE pseudo = :pseudo';

        $user1 = $db->findOne($query, [
            ':pseudo' => $_POST['pseudo']
        ]);
        if($_SESSION['user']['pseudo']==$_POST["pseudo"])
        {
            
        }  
        //Si il y a déjà ce pseudo dans la bdd  
        elseif(!empty($user1))
        {
            $error1 = "Il y a déjà un compte associé à ce pseudo";
            include '../view/compteView.phtml';
            return $error1;
        }

        //Vérif  de l'envoi de l'utilisateur
        $mailcontrol = $control->mailControl($_POST['email']);
        $pseudocontrol = $control->htmlControl($_POST['pseudo']);
        $zipcontrol = $control->htmlControlForm($_POST['zip_code']);
        $prenomcontrol = $control->htmlControlForm($_POST['first_name']);
        $nomcontrol = $control->htmlControlForm($_POST['last_name']);
        $adressecontrol = $control->htmlControlForm($_POST['address']);
        $villecontrol = $control->htmlControlForm($_POST['city']);

        if($mailcontrol != 3 && $mailcontrol != false && $pseudocontrol != 2 && $pseudocontrol != false && $zipcontrol != 1 && $zipcontrol != false && $prenomcontrol != 1 && $nomcontrol != 1 && $adressecontrol != 1 && $villecontrol != 1 && $prenomcontrol != false && $nomcontrol != false && $adressecontrol != false && $villecontrol != false)
        {
            // Edition d'un compte.
            $query ='UPDATE user
            SET first_name = :first_name,
            last_name = :last_name,
            pseudo = :pseudo,
            email = :email,
            address = :address,
            zip_code = :zip_code,
            city = :city
                
            WHERE id = :userId';

            // On instencie la class Controller pour vérifier ce que rentre l'utilsateur
            $db->executeSql($query, [
                ':first_name' =>$control->htmlControlForm($_POST['first_name']),
                ':last_name' => $control->htmlControlForm($_POST['last_name']),
                ':pseudo' =>  $control->htmlControl($_POST['pseudo']),
                ':email' =>  $control->mailControl($_POST['email']),
                ':address' => $control->htmlControlForm($_POST['address']),
                ':zip_code' => $control->htmlControlForm($_POST['zip_code']),
                ':city' => $control->htmlControlForm($_POST['city']),
                ':userId' => (int) $_SESSION['user']['id']
            ]);

            $header= $_SESSION['user']['id'];
            header("Location: compteController.php?id=$header");
            exit;
        }

        // Si la vérif de l'envoi de l'utilisateur est fausse: insertion des messages d'erreurs
        else
        {
            if($mailcontrol == false)
            $er_mail = "Le mail ne peut pas être vide";

            if($mailcontrol == 3)
            $er_mail1 = "Le mail n'est pas valide";

            if($pseudocontrol == false)
            $er_nom = "Le pseudo ne peut pas être vide";

            if($zipcontrol == false)
            $er_nom2 = "le code postal ne peut pas être vide";

            if($pseudocontrol == 2)
            $er_nom1 = "Ne pas utiliser de caractères spéciaux";

            if($zipcontrol == 1)
            $er_nom3 = "Ne pas utiliser de caractères spéciaux";
            
            if($prenomcontrol == false)
            $er_nomform = "Le prénom ne peut pas être vide";

            if($nomcontrol == false)
            $er_nomform2 = "Le nom ne peut pas être vide";

            if($adressecontrol == false)
            $er_nomform1 = "L'adresse ne peut pas être vide";

            if($villecontrol == false)
            $er_nomform3 = "La ville ne peut pas être vide";

            if($prenomcontrol == 1)
            $er_nomform4 = "Ne pas utiliser de caractères spéciaux";

            if($nomcontrol == 1)
            $er_nomform5 = "Ne pas utiliser de caractères spéciaux";

            if($adressecontrol == 1)
            $er_nomform6 = "Ne pas utiliser de caractères spéciaux";

            if( $villecontrol == 1)
            $er_nomform7 = "Ne pas utiliser de caractères spéciaux";

            include '../view/compteView.phtml';
        }
    }    
} 
else
{
    header('Location: forumController.php');
}  
