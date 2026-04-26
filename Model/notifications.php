<?php
include "connexion.php";
class Notification
{
    private $id;
    private $utilisateur_id;
    private $type;
    private $reference_id;
    private $is_read;
    private $dateCreation;

    public function __construct($id= null, $utilisateur_id= null, $type= null, $reference_id= null, $is_read= null, $dateCreation= null)
    {
        $this->id = $id;
        $this->utilisateur_id = $utilisateur_id;
        $this->type = $type;
        $this->reference_id = $reference_id;
        $this->is_read = $is_read;
        $this->dateCreation = $dateCreation;
    }

    public function __get($att)
    {
        if (!isset($this->$att))
            return "erreur. Attribut non défini!";
        return $this->$att;
    }

    public function __set($att, $val)
    {
        $this->$att = $val;
    }

    public function __isset($att)
    {
        return isset($this->$att);
    }
   
public static function creer($utilisateur_id, $type, $reference_id) {
    global $bdd;
    
    $stmt = $bdd->prepare("INSERT INTO notifications
                  SET utilisateur_id = :utilisateur_id, 
                      type = :type, 
                      reference_id = :reference_id,
                      is_read = 0,
                      dateCreation = NOW()");
    
    $stmt->bindParam(":utilisateur_id", $utilisateur_id);
    $stmt->bindParam(":type", $type);
    $stmt->bindParam(":reference_id", $reference_id);
    
    return $stmt->execute();
}




public static function getNotificationsUtilisateur($utilisateurId) {
    global $bdd;
    
    $stmt = $bdd->prepare("SELECT n.*, 
                                  u1.nom as demandeur_nom,
                                  u2.nom as recepteur_nom
                           FROM notifications n
                           LEFT JOIN demande_amis d ON n.reference_id = d.id
                           LEFT JOIN utilisateurs u1 ON d.demandeur_id = u1.id
                           LEFT JOIN utilisateurs u2 ON d.recepteur_id = u2.id
                           WHERE n.utilisateur_id = :utilisateurId 
                           ORDER BY n.dateCreation DESC");
    
    $stmt->bindParam(":utilisateurId", $utilisateurId);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
 public static function liste ($id){
        global $bdd;
        $stmt=$bdd->prepare("SELECT n.*, d.id as demande_id, u.nom
         FROM notifications n
         LEFT JOIN demande_amis d ON n.reference_id = d.id
        LEFT JOIN utilisateurs u ON u.id = d.demandeur_id
         WHERE n.utilisateur_id = :id
          ORDER BY n.dateCreation DESC");
        $stmt->bindParam(':id', $id);
          $stmt->execute();
          return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    }
      public  static function getNombreNonLues($utilisateurId) {
        global $bdd;
        $stmt=$bdd->prepare("SELECT COUNT(*) as nb
         from notifications 
     WHERE utilisateur_id = :utilisateurId AND is_read = 0");
        $stmt->bindParam(":utilisateurId", $utilisateurId);
          $stmt->execute();
           $result = $stmt->fetch(PDO::FETCH_ASSOC);
         return $result['nb'];
    }
         public static function marquerCommeLue($notificationId, $utilisateurId) {
        global $bdd;

        $stmt = $bdd->prepare("UPDATE notifications SET is_read=1 WHERE id = :id AND utilisateur_id = :utilisateur");
         $stmt->bindParam(":id", $notificationId);
        $stmt->bindParam(":utilisateur", $utilisateurId);
        $stmt->execute();
    }
       public  static function marquerToutCommeLu($utilisateurId){
        global $bdd;

        $stmt = $bdd->prepare("UPDATE notifications SET is_read=1 WHERE utilisateur_id = :utilisateurId AND is_read = 0 ");
          $stmt->bindParam(":utilisateurId", $utilisateurId);
        
        $stmt->execute();
    }



}
?>