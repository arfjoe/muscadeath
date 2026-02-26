<?php
header( 'content-type: text/html; charset=utf-8' );
if(empty($_POST))
{
$template = '../view/billetView';
include '../view/layoutView.phtml';
}
else
{
    // On inclue la class Controller pour utiliser ses méthodes
    require_once 'Controller.php';
    $control = new Controller();

    $nom=$control->htmlControlForm($_POST['nom']); 
    $mail=$control-> mailControl($_POST['email']); 
    $objet=$control->htmlControlForm1($_POST['objet']); 
    $message=$control->htmlControlForm1($_POST['message']); 
    $destinataire="matthieu-neo@hotmail.fr";
    $message = utf8_decode($message);
    $objet = utf8_decode($objet);
    $contenu="Nom: $nom\nMessage: $message\nMail: $mail"; 

    if($mail != 3 && $mail != false && $message != 1 && $message != false &&  $nom != 1 && $objet != 1)
    {
        if (mail($destinataire,$objet,$contenu,$contenu)) 
        { ?>
        <script language="javascript" type="text/javascript">
         alert('Merci pour votre message nous vous contacterons bientôt.');
        window.location = '../index.php';
        </script>
<?php 
     }
        else
        {     
        ?>
        <script language="javascript" type="text/javascript">
        alert("Une erreur s'est produite");
        window.location = '../index.php';
        </script> 
<?php 
        }            
    }
    else
    {
        if($mail == false)
         $er_mail = "Le mail ne peut pas être vide";

        if($mail == 3)
        $er_mail1 = "Le mail n'est pas valide";

        if($message == false)
        $er_message = "Le message ne peut pas être vide";

        if($message == 1)
        $er_message1 = "Ne pas utiliser de caractères spéciaux dans le message";

        if($nom == 1)
        $er_nom = "Ne pas utiliser de caractères spéciaux dans le nom";

        if($objet == 1)
        $er_objet = "Ne pas utiliser de caractères spéciaux dans l'objet";
        
        $template = '../view/billetView';
        include '../view/layoutView.phtml';
    }    
} 


   

 
