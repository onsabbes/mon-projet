<?php
include "connexion.php";
class DemandeAmi
{
    private $id;
    private $demandeur_id;
    private $recepteur_id; 
    private $statut;
    private $dateCreation; 

    public function __construct($id= null, $demandeur_id= null, $recepteur_id= null, $statut= null, $dateCreation= null)
    {
        $this->id = $id;
        $this->demandeur_id = $demandeur_id;
        $this->recepteur_id = $recepteur_id;
        $this->statut = $statut;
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
     public function rechercher($nom){
           global $bdd;
               $nom = "%$nom%";
     $stmt = $bdd->prepare("SELECT * FROM Utilisateurs where nom LIKe:nom");
         $stmt->bindParam(':nom', $nom);
          $stmt->execute();
          return $stmt->fetchAll();
}
 public static function envoyerDemande($demandeur_id,$recepteur_id) {
            global $bdd;

        $stmt=$bdd->prepare("INSERT INTO  demande_amis
                  SET demandeur_id = :demandeur_id, 
                      recepteur_id = :recepteur_id, 
                      statut = 'EN_ATTENTE', 
                      dateCreation = NOW()");
        
     
        
        $stmt->bindParam(":demandeur_id", $demandeur_id);
        $stmt->bindParam(":recepteur_id", $recepteur_id);
        
        if($stmt->execute()) {
            
            
        return $bdd->lastInsertId();
        }
        return false;
    }
    public static function getDemandesEnvoyeesParMoi($userId) {
         global $bdd;

         $sql = "SELECT d.id as id_demande, 
                       d.demandeur_id,
                       d.recepteur_id,
                       d.statut, 
                       d.dateCreation as date_demande,
                       u.nom, 
                       u.email 
                FROM demande_amis d
                JOIN utilisateurs u ON u.id = d.recepteur_id
                WHERE d.demandeur_id = :user_id 
                ORDER BY d.dateCreation DESC";
        
        $stmt = $bdd->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function annulerDemande($demandeId, $userId) {
 global $bdd;
  
        $sql = "DELETE FROM demande_amis 
                WHERE id = :demande_id 
                AND demandeur_id = :user_id 
                AND statut = 'EN_ATTENTE'";
        
        $stmt = $bdd->prepare($sql);
        $stmt->execute([
            ':demande_id' => $demandeId,
            ':user_id' => $userId
        ]);
        
       
        return $stmt->rowCount() > 0;}

public static function accepterDemande($id, $recepteur_id, $demandeur_id) {
    global $bdd;
    
    $stmt = $bdd->prepare("UPDATE demande_amis
                          SET statut = 'ACCEPTEE' 
                          WHERE id = :id AND recepteur_id = :recepteur_id");
    
    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":recepteur_id", $recepteur_id);
    
    if($stmt->execute()) {
        
        return Ami::creerAmitie($demandeur_id, $recepteur_id);
    }
    return false;
}
 public static function refuserDemande($id, $recepteur_id) {
    global $bdd;

    $stmt = $bdd->prepare("UPDATE demande_amis 
                           SET statut = 'REJETEE' 
                           WHERE id = :id AND recepteur_id = :recepteur_id");
    
    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":recepteur_id", $recepteur_id);
    
    return $stmt->execute();
}
  public static function getDemandesEnAttente($utilisateurId) {
    global $bdd;
    $stmt = $bdd->prepare("SELECT dr.*, u.nom, u.email, u.image 
              FROM demande_amis dr
              JOIN utilisateurs u ON dr.demandeur_id = u.id 
              WHERE dr.recepteur_id = :utilisateurId AND dr.statut = 'EN_ATTENTE'
              ORDER BY dr.dateCreation DESC");
    
    $stmt->bindParam(":utilisateurId", $utilisateurId);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    public static function demandeExistante($demandeur_id, $recepteur_id) {
          global $bdd;
        $stmt = $bdd->prepare( "SELECT * FROM   demande_amis
                  WHERE ((demandeur_id = :demandeur_id AND recepteur_id = :recepteur_id)
                  OR (demandeur_id = :recepteur_id AND recepteur_id = :demandeur_id))
                  AND statut != 'REJETEE'");
        
    
        $stmt->bindParam(":demandeur_id", $demandeur_id);
        $stmt->bindParam(":recepteur_id", $recepteur_id);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
      
       public static function getDemandeParId($id) {
           global $bdd;
       $stmt = $bdd->prepare( "SELECT * FROM  demande_amis WHERE id = :id");
    
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


}

    
    
    