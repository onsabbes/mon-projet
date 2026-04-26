

    <?php
    include("../Model/notifications.php");
    session_start();


    /*
      Marquer une notification comme lue
     */
    function marquerNotificationLue()
    {
        if (!empty($_POST["id"]) && !empty($_SESSION['user_id'])) {
            return Notification::marquerCommeLue($_POST["id"], $_SESSION['user_id']);
        }
        return 0;
    }

    /*
      Marquer toutes les notifications comme lues
     */
    function marquerToutesNotificationsLues()
    {
        if (!empty($_SESSION['user_id'])) {
            return Notification::marquerToutCommeLu($_SESSION['user_id']);
        }
        return 0;
    }


    // Marquer une notification comme lue (GET)
    if (isset($_POST["action"]) && $_POST["action"] == "marquer_lue" && isset($_POST["id"])) {
        $resultat = marquerNotificationLue();
        
        if ($resultat)
             header("Location: ../Vue/accueil.php");
            
        
        else{
            header("Location: ../Vue/notifications.php");
        }
            
        
        
        exit();
    }

    // Marquer toutes les notifications comme lues 
    if (isset($_POST["action"]) && $_POST["action"] == "marquer_tout_lu") {
        $resultat = marquerToutesNotificationsLues();
        
        if ($resultat){
          header("Location: ../Vue/accueil.php");}
        else{
           
         header("Location: ../Vue/notifications.php");
      
        exit();
    }
    }
    // Si aucune action, rediriger
    header("Location: ../Vue/notifications.php");
    exit();
    
    ?>

