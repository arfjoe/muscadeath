<?php

if (empty($_POST)) 
{
    include '../view/signupView.phtml';
} 
else 
{   
    // On inclue les class Controller et Database pour utiliser leurs méthodes
    require_once '../model/Database.php';
    require_once 'Controller.php';
    $db = new Database();
    $control = new Controller();

    // Vérifier si l'email existe déjà en bdd
    $query =
    'SELECT id, first_name, last_name, pseudo, birth_date, email, password, address, zip_code,  city
    FROM user
    WHERE email = :email';
    $user = $db->findOne($query, [
        ':email' => $_POST['email']
    ]);

    // Si il y a déjà un email dans la bdd
    if(!empty($user))
    {
        $error = "Il y a déjà un compte associé à cette adresse email";
        include '../view/signupView.phtml';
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

    //Si il y a déjà ce pseudo dans la bdd
    if(!empty($user1))
    {
        $error1 = "Il y a déjà un compte associé à ce pseudo";
        include '../view/signupView.phtml';
        return $error1;
    }
    
    //Vérif  de l'envoi de l'utilisateur
    $passcontrol = $control->passwordControl($_POST['password']);
    $mailcontrol = $control->mailControl($_POST['email']);
    $datecontrol = $control->birthDate($_POST['birth_date']);
    $pseudocontrol = $control->htmlControl($_POST['pseudo']);
    $zipcontrol = $control->zipControl($_POST['zip_code']);
    $prenomcontrol = $control->htmlControlForm($_POST['first_name']);
    $nomcontrol = $control->htmlControlForm($_POST['last_name']);
    $adressecontrol = $control->htmlControlForm($_POST['address']);
    $villecontrol = $control->htmlControlForm($_POST['city']);

    if($passcontrol != false && $mailcontrol != 3 && $mailcontrol != false && $datecontrol != false && $pseudocontrol != 2 && $pseudocontrol != false && $zipcontrol != "x" && $zipcontrol != false && $prenomcontrol != 1 && $nomcontrol != 1 && $adressecontrol != 1 && $villecontrol != 1 && $prenomcontrol != false && $nomcontrol != false && $adressecontrol != false && $villecontrol != false)
    {

    //Insertion d'un Utilsateur dans la bdd
    $query =
        'INSERT INTO
			user
			(first_name, last_name, pseudo, birth_date, email, password, address, zip_code, city, is_admin, created_at)
		VALUES
			(:first_name, :last_name, :pseudo, :birth_date, :email, :password, :address, :zip_code, :city, 0, NOW())
        ';
    // On instencie la class Controller pour vérifier ce que rentre l'utilsateur
    $db->executeSql($query, [
        ':first_name' => $control->htmlControlForm($_POST['first_name']),
        ':last_name' => $control->htmlControlForm($_POST['last_name']),
        ':pseudo' => $control->htmlControl($_POST['pseudo']),
        ':birth_date' => $control->birthDate($_POST['birth_date']),
        ':email' => $control->mailControl($_POST['email']),
        ':password' => $control->passwordControl($_POST['password']),
        ':address' => $control->htmlControlForm($_POST['address']),
        ':zip_code' => $control->zipControl($_POST['zip_code']),
        ':city' => $control->htmlControlForm($_POST['city'])
    ]);
        header('Location: loginController.php');
        exit();
    }

    // Si la vérif de l'envoi de l'utilisateur est fausse: insertion des messages d'erreurs
    else
    {
        if($passcontrol == false)
        $er_mdp = "Mot de passe trop court: 6 caractères minimum";

        if($mailcontrol == false)
         $er_mail = "Le mail ne peut pas être vide";

        if($mailcontrol == 3)
        $er_mail1 = "Le mail n'est pas valide";

        if($datecontrol == false)   
        $er_date = "Merci de rentrer une date au format proposé";

        if($pseudocontrol == false)
        $er_nom = "Le pseudo ne peut pas être vide";

        if($zipcontrol == false)
        $er_nom2 = "le code postal ne peut pas être vide";

        if($pseudocontrol == 2)
        $er_nom1 = "Rentrer un pseudo correct";

        if($zipcontrol == "x")
        $er_zip = "Rentrez un code postal à 5 chiffres";
        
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

        include '../view/signupView.phtml';
    }
}

