
    

<?php
session_start();

include("../Model/Utilisateurs.php");


function inscrireUtilisateur()
{
   
    if (!empty($_POST["nom"]) &&!empty($_POST["email"]) &&!empty($_POST["motDePasse"])
    ) {
        $user = new Utilisateurs();


        return $user->inscription( $_POST["nom"],$_POST["email"], $_POST["motDePasse"] );
    } else {
        return false;
    }
}
function modifierProfil()
{
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }

    $nom = $_POST["nom"];
    $email = $_POST["email"];

    // Image (optionnelle)
    $image = null;

   

    // Création objet utilisateur
    $user = new Utilisateurs();
    $user->id = $_SESSION["user_id"];
    $user->nom = $nom;
    $user->email = $email;
    $user->image = $image;
      if (!empty($_POST["motDePasse"])) {
        $user->motDePasse = $_POST["motDePasse"];
    }

    // Appel modèle
    return $user->Modificationprofil();
}
if (isset($_POST["inscrire"])) {

    $result = inscrireUtilisateur();

    if ($result === "exists") {
        
        header("Location: ../Vue/View_inscription.php");
        exit;

    } else {
        

         // 🔥 récupérer utilisateur par email 
        $user = new Utilisateurs();
        $data = $user->findByEmail($_POST["email"]);

        $_SESSION["user_id"] = $data["id"];
        $_SESSION["nom"] = $_POST["nom"];

        header("Location: ../Vue/profil.php");
        exit;
    }

}


if (isset($_POST["login"])) {

    $user = new Utilisateurs();

    $result = $user->connexion($_POST["email"], $_POST["motDePasse"]);

    if ($result) {

        $_SESSION["user_id"] = $result["id"]; 
        $_SESSION["nom"] = $result["nom"];
        

        header("Location: ../Vue/profil.php");
        exit;
        

    } else {
        header("Location: ../Vue/View_login.php");
        exit;
    }
}





if (isset($_POST["update"])) {

    $result = modifierProfil();

    if ($result) {
        echo '<script>alert("Profil modifié")</script>';
    } else {
        echo '<script>alert("Aucune modification!")</script>';
    }
     header("Location: ../Vue/profil.php");

   
}

if (isset($_POST["delete"])) {

    $u = new Utilisateurs();
    $u->id = $_SESSION["user_id"];

    $result = $u->supprimer();

    if ($result) {

        session_destroy();

        header("Location: ../Vue/View_login.php");
        exit;

    } else {
        header("Location: ../Vue/profil.php");
        exit;
    }
}
    if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: ../Vue/View_login.php");
    exit;
}

?>







</body>
</html>

