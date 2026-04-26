<?php
include_once("connexion.php");

class Ami
{
    private $id;
    private $utilisateur1_id;
    private $utilisateur2_id;
    private $dateCreation;

    public function __construct($id= null, $utilisateur1_id= null, $utilisateur2_id= null, $dateCreation= null)
    {
        $this->id = $id;
        $this->utilisateur1_id = $utilisateur1_id;
        $this->utilisateur2_id = $utilisateur2_id;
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
public static function creerAmitie($utilisateur1_id, $utilisateur2_id) {
    global $bdd;
    
    $stmt = $bdd->prepare("INSERT INTO amis  
                  SET utilisateur1_id = :user1, 
                      utilisateur2_id = :user2, 
                      dateCreation = NOW()");
   
    $user1 = min($utilisateur1_id, $utilisateur2_id);
    $user2 = max($utilisateur1_id, $utilisateur2_id);
    
    $stmt->bindParam(":user1", $user1);
    $stmt->bindParam(":user2", $user2);
    
    return $stmt->execute();
}
    public static function getListeAmis($utilisateurId) {
      global $bdd;
         $stmt=$bdd->prepare("SELECT u.id, u.nom, u.email, u.image 
                  FROM utilisateurs u
                  WHERE u.id IN (
                      SELECT utilisateur1_id FROM amis WHERE utilisateur2_id = :utilisateurId
                      UNION
                      SELECT utilisateur2_id FROM amis WHERE utilisateur1_id = :utilisateurId
                  )
                  ORDER BY u.nom");
        
       
        $stmt->bindParam(":utilisateurId", $utilisateurId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

       public static function supprimerAmitie($utilisateurId, $amiId) {
             global $bdd;
         $stmt=$bdd->prepare("DELETE FROM amis 
                  WHERE (utilisateur1_id = :user1 AND utilisateur2_id = :user2)
                  OR (utilisateur1_id = :user2 AND utilisateur2_id = :user1)");
        
        $stmt->bindParam(":user1", $utilisateurId);
        $stmt->bindParam(":user2", $amiId);
        
        if($stmt->execute()) {
            
          self::supprimerDemandeAmitie($utilisateurId, $amiId);
            return true;
        }
        return false;
    }
     private static function supprimerDemandeAmitie($utilisateurId, $amiId) {
         global $bdd;
         $stmt=$bdd->prepare("DELETE FROM demande_amis 
                  WHERE (demandeur_id = :user1 AND recepteur_id = :user2)
                  OR (demandeur_id = :user2 AND recepteur_id = :user1)");
        
        
        $stmt->bindParam(":user1", $utilisateurId);
        $stmt->bindParam(":user2", $amiId);
        return $stmt->execute();
    }
    public static function rechercherAmi($utilisateurId, $nom) {
      global $bdd;
         $stmt=$bdd->prepare("SELECT u.id, u.nom, u.email, u.image 
                  FROM utilisateurs u
                  WHERE (u.nom LIKE :nom )
                  AND u.id IN (
                      SELECT utilisateur1_id FROM amis WHERE utilisateur2_id = :utilisateurId
                      UNION
                      SELECT utilisateur2_id FROM amis WHERE utilisateur1_id = :utilisateurId
                  )
                  ORDER BY u.nom");
        
       
        $stmt->bindParam(":nom",$nom);
        $stmt->bindParam(":utilisateurId", $utilisateurId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
         public static function estAmi($utilisateurId, $amiId) {
        global $bdd;
      $stmt=$bdd->prepare ("SELECT * FROM  amis 
                  WHERE (utilisateur1_id = :user1 AND utilisateur2_id = :user2)
                  OR (utilisateur1_id = :user2 AND utilisateur2_id = :user1)");
        
        $stmt->bindParam(":user1", $utilisateurId);
        $stmt->bindParam(":user2", $amiId);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    
    
    }?>