<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../Vue/View_login.php");
    exit();
}

include("../Model/Utilisateurs.php");
include("../Model/demande_amis.php");
include("../Model/amis.php");
include("../Model/notifications.php");


function envoyerDemandeAmi()
{
    if (!empty($_POST["id"]) && !empty($_SESSION['user_id'])) {

        $demandeur_id = $_SESSION['user_id'];
        $recepteur_id = $_POST["id"];

        if (DemandeAmi::demandeExistante($demandeur_id, $recepteur_id)||Ami::estAmi($demandeur_id, $recepteur_id)
) {
            return 0;
        }

        $resultat = DemandeAmi::envoyerDemande($demandeur_id, $recepteur_id);

        if ($resultat) {
            Notification::creer($recepteur_id, 'demandeAmitié', $resultat);
            return 1;
        }
    }
    return 0;
}


// ---------------- ACCEPT ----------------
function accepterDemandeAmi()
{
    if (!empty($_POST["id"]) && !empty($_SESSION['user_id'])) {

        $demandeId = $_POST["id"];
        $demande = DemandeAmi::getDemandeParId($demandeId);

        if ($demande && $demande['recepteur_id'] == $_SESSION['user_id']) {

            if (DemandeAmi::accepterDemande(
                $demandeId,
                $_SESSION['user_id'],
                $demande['demandeur_id']
            )) {
                Notification::creer($demande['demandeur_id'], 'demandeAcceptée', $demandeId);
                return 1;
            }
        }
    }
    return 0;
}


// ---------------- REFUSER ----------------
function refuserDemandeAmi()
{
    if (!empty($_POST["id"]) && !empty($_SESSION['user_id'])) {

        $demandeId = $_POST["id"];
        $demande = DemandeAmi::getDemandeParId($demandeId);

        if ($demande && $demande['recepteur_id'] == $_SESSION['user_id']) {

            if (DemandeAmi::refuserDemande($demandeId, $_SESSION['user_id'])) {
                Notification::creer($demande['demandeur_id'], 'demandeRefusée', $demandeId);
                return 1;
            }
        }
    }
    return 0;
}


// ---------------- SUPPRIMER AMI ----------------
function supprimerAmi()
{
    if (!empty($_POST["id"]) && !empty($_SESSION['user_id'])) {
        return Ami::supprimerAmitie($_SESSION['user_id'], $_POST["id"]);
    }
    return 0;
}
function annulerDemandeAmi()
{
    if (!empty($_POST["id"]) && !empty($_SESSION['user_id'])) {
        $demandeId = $_POST["id"];
        return DemandeAmi::annulerDemande($demandeId, $_SESSION['user_id']);
    }
    return 0;
}






// ---- ENVOYER DEMANDE ----
if (isset($_POST["action"]) && $_POST["action"] == "envoyer") {

    $resultat = envoyerDemandeAmi();

    if ($resultat)
       echo "Demande envoyée !";
    else
        echo  "Erreur !";

    header("Location: ../Vue/accueil.php");

}


// ---- ACCEPTER ----
elseif (isset($_POST["action"]) && $_POST["action"] == "accepter") {

    $resultat = accepterDemandeAmi();
   

    header("Location: ../Vue/accueil.php");
    exit();
}


// ---- REFUSER ----
elseif (isset($_POST["action"]) && $_POST["action"] == "refuser") {

    $resultat = refuserDemandeAmi();

   

    header("Location: ../Vue/accueil.php");
    exit();
}


// ---- SUPPRIMER AMI ----
elseif (isset($_POST["action"]) && $_POST["action"] == "supprimer") {

    $resultat = supprimerAmi();

   

    header("Location: ../Vue/listeamis.php");
    exit();
}elseif (isset($_POST["action"]) && $_POST["action"] == "annuler_demande") {

    $resultat = annulerDemandeAmi();

    
    header("Location: ../Vue/accueil.php");
    exit();

}
// ========== RECHERCHE ==========
if (isset($_POST['submitRecherche'])) {

    if (empty($_POST['recherche'])) {
        header("Location: ../Vue/listeamis.php");
        exit();
    }

    $motCle = trim($_POST['recherche']);
    $userId = $_SESSION['user_id'];

    $resultats = Ami::rechercherAmi($userId, $motCle);

    $_SESSION['resultats_recherche'] = $resultats;

    header("Location: ../Vue/listeamis.php");
    exit();
}