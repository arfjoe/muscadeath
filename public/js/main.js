// Vérification des mots de passes!!
function validation(f) {
  if (f.password.value == '' || f.verif_password.value == '') {
    alert('Merci de remplir les deux champs mot de passe');
    f.password.focus();
    return false;
    }
  else if (f.password.value != f.verif_password.value) {
    alert('Ce ne sont pas les mêmes mots de passe!');
    f.password.focus();
    return false;
    }
  else if (f.password.value == f.verif_password.value) {
    return true;
    }
  else {
    f.password.focus();
    return false;
    }
  }
   
  // Vérification des modifs de commentaire!!
    function Empty(){
      let stc = document.forms['myForms'].editcomcontent.value;
      if( !stc.replace(/\s+/, '').length ) {
        alert( "Merci de ne pas mettre un commentaire vide" );
        return false;
      } 
    }

  // Vérification des modifs de sujet!!
    function isEmpty(){
      let str = document.forms['myForm'].contentSubj.value;
      let stt = document.forms['myForm'].titleSubj.value;
      if( !str.replace(/\s+/, '').length ) {
        alert( "Merci de ne pas mettre un sujet vide" );
          return false;
      }
      if( !stt.replace(/\s+/, '').length ) {
        alert( "Merci de ne pas mettre un titre vide" );
        return false;
      }
      }

// Retour en haut de page
document.addEventListener('DOMContentLoaded', function() {
  const backToTop = document.getElementById('cRetour');
  if (!backToTop) {
    return;
  }

  window.onscroll = function() {
    backToTop.className = (window.pageYOffset > 100) ? 'cVisible' : 'cInvisible';
  };
});


// Compte à rebours avant le début du festival
function compte_a_rebours()
{
    let compteAReboursElement = document.getElementById('compte_a_rebours');
    if (!compteAReboursElement) {
        return;
    }

    let date_actuelle = new Date();
    let date_evenement = new Date('Sept 18 15:00:00 2026');
    let total_secondes = (date_evenement - date_actuelle) / 1000;

    let prefixe = 'Le Muscadeath 2026 commence dans: ';
    if (total_secondes < 0)
    {
        prefixe = 'Le Muscadeath 2025 a commencé il y a: ';
        total_secondes = Math.abs(total_secondes);
    }

    if (total_secondes > 0)
    {
        let jours = Math.floor(total_secondes / (60 * 60 * 24));
        let heures = Math.floor((total_secondes - (jours * 60 * 60 * 24)) / (60 * 60));
        let minutes = Math.floor((total_secondes - ((jours * 60 * 60 * 24 + heures * 60 * 60))) / 60);
        let secondes = Math.floor(total_secondes - ((jours * 60 * 60 * 24 + heures * 60 * 60 + minutes * 60)));

        let et = 'et';
        let mot_jour = 'jours,';
        let mot_heure = 'heures,';
        let mot_minute = 'minutes,';
        let mot_seconde = 'secondes';

        if (jours == 0)
        {
            jours = '';
            mot_jour = '';
        }
        else if (jours == 1)
        {
            mot_jour = 'jour,';
        }

        if (heures == 0)
        {
            heures = '';
            mot_heure = '';
        }
        else if (heures == 1)
        {
            mot_heure = 'heure,';
        }

        if (minutes == 0)
        {
            minutes = '';
            mot_minute = '';
        }
        else if (minutes == 1)
        {
            mot_minute = 'minute,';
        }

        if (secondes == 0)
        {
            secondes = '';
            mot_seconde = '';
            et = '';
        }
        else if (secondes == 1)
        {
            mot_seconde = 'seconde';
        }

        if (minutes == 0 && heures == 0 && jours == 0)
        {
            et = '';
        }

        compteAReboursElement.innerHTML = prefixe + jours + ' ' + mot_jour + ' ' + heures + ' ' + mot_heure + ' ' + minutes + ' ' + mot_minute + ' ' + et + ' ' + secondes + ' ' + mot_seconde;
    }
    else
    {
        compteAReboursElement.innerHTML = 'Compte à rebours terminé.';
    }

    setTimeout(compte_a_rebours, 1000);
}
compte_a_rebours();
