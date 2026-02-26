<?php

 if (empty($_POST)) 
 {
     include '../view/loginView.phtml';
 } 
 else 
 {

    // On inclue la Database pour utiliser ses méthodes
     require_once '../model/Database.php';
     $db = new Database();

     // Vérifier si l'email existe déjà en bdd
     $query =
    'SELECT id, first_name, last_name, pseudo, email, password, address, zip_code, city, is_admin
    FROM user
    WHERE email = :email';
     $user = $db->findOne($query, [
         ':email' => $_POST['email']
     ]);

      // Est-ce qu'on a bien trouvé un utilisateur ?
      if(empty($user))
      {
          $error = "Il n'y a pas de compte associé à cette adresse email";
          include '../view/loginView.phtml';
          return $error;        
      }
  
      // Est-ce que le mot de passe spécifié est correct par rapport à celui stocké ?
      if(!password_verify($_POST['password'], $user['password']))
      {
        $error1 = 'Le mot de passe spécifié est incorrect';
        include '../view/loginView.phtml';
        return $error1;
      }

     // Création de la session
     if(session_status() == PHP_SESSION_NONE)
     {
         session_start();
     }
     session_regenerate_id(true);
 
     $_SESSION['user'] = [];
 
     $_SESSION['user']['id'] = $user['id'];
     $_SESSION['user']['pseudo'] = $user['pseudo'];
     $_SESSION['user']['email'] = $user['email'];
     $_SESSION['user']['admin'] = $user['is_admin'] ?? 0;
 
     header('Location: forumController.php');
     exit();
 }
 

