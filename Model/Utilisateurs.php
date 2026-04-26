<?php
include "connexion.php";
class Utilisateurs {
    private $id;
    private $nom;
    private $email;
    private $motDePasse;
    private $image; 
    private $dateCreation; 
    public function __construct($id = null, $nom = null, $email = null, $mdp = null, $image = null, $date = null) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->motDePasse = $mdp;
        $this->image = $image;
        $this->dateCreation = $date;
    }
    
    function __get($att)
    {
        if (!isset($this->$att)) return "erreur. Attribut non défini pour l'objet! <br>";
        return $this->$att;
    }
    function __set($att, $val)
    {
        $this->$att = $val;
    }
    function __isset($att)
    {
        return isset($this->$att);
    }
    public function __toString() {
    return "<b>Nom:</b> {$this->nom} <br>
            <b>Email:</b> {$this->email} <br>
            <b>Date:</b> {$this->dateCreation}";}


public function inscription($nom, $email, $motpasse)
{
    global $bdd;

    try {

        $email = trim($email);
        $stmt = $bdd->prepare("SELECT id FROM utilisateurs WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->fetch()) {
            return "exists";
        }

       
        $hash = password_hash($motpasse, PASSWORD_DEFAULT);

     
        $stmt1 = $bdd->prepare("INSERT INTO utilisateurs(nom, email, motDePasse)
            VALUES(:nom, :email, :mdp);
        ");

        $stmt1->bindParam(':nom', $nom);
        $stmt1->bindParam(':email', $email);
        $stmt1->bindParam(':mdp', $hash);
    

        return $stmt1->execute();

    } catch (PDOException $e) {
        return false;
    }}
   
    public  function  connexion($email,$motDePasse)
    {
        global $bdd;
        
        $stmt=$bdd->prepare("SELECT * from utilisateurs where email=:email");
         $stmt->bindParam(':email', $email);
         $stmt->execute();
          $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($motDePasse, $user['motDePasse'])) {
        return $user;
    }
    return false;
     }
        
  public function Modificationprofil()
{
    global $bdd;

    try {

        if (!empty($this->image)) {
            $sql = "UPDATE utilisateurs  SET nom = :nom,email = :email, image = :image,motDePasse = :mdp
                    WHERE id = :id";
        } else {
            $sql = "UPDATE utilisateurs SET nom = :nom,email = :email,motDePasse = :mdp
                    WHERE id = :id";
        }

        $stmt = $bdd->prepare($sql);

        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':email', $this->email);

        // hash password
        //$hash = password_hash($this->motDePasse, PASSWORD_DEFAULT);
        $stmt->bindParam(':mdp', $this->motDePasse);

        if (!empty($this->image)) {
            $stmt->bindParam(':image', $this->image);
        }

        return $stmt->execute();

    } catch (PDOException $e) {
        return false;
    }
}
   public static function getUserById($id)
{
    global $bdd;

    $reqPrep = $bdd->prepare("SELECT id, nom, email, image FROM utilisateurs WHERE id = :id");
    $reqPrep->bindParam(':id', $id);
    $reqPrep->execute();

    $data = $reqPrep->fetch(PDO::FETCH_ASSOC);

   return $data;
}
function supprimer() {
     global $bdd; 
     $stmt = $bdd->prepare("DELETE FROM utilisateurs WHERE id = :id"); 
     $stmt->bindParam(':id', $this->id); 
     $stmt->execute();
     $stmt->closeCursor();
       if ($stmt->rowCount() > 0) 
        return true;
      else 
        return false; 
     }
    public static function rechercherUtilisateurs($mot, $id) 
{
    global $bdd;

    $motModele = "%$mot%"; 

    $stmt = $bdd->prepare("SELECT * FROM utilisateurs
                           WHERE id != :id
                           AND (nom LIKE :mot OR email LIKE :mot) 
                           ORDER BY nom"); 
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':mot', $motModele);
    $stmt->execute();

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();

    return $users;
}

public function findByEmail($email)
{
    global $bdd;

    $stmt = $bdd->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
public static function getNombreAmis($utilisateurId) {
     global $bdd;
     $stmt = $bdd->prepare("SELECT COUNT(*) as nb FROM amis 
                  WHERE utilisateur1_id = :utilisateurId OR utilisateur2_id = :utilisateurId");
 $stmt->bindParam(":utilisateurId", $utilisateurId);
        $stmt->execute();
        
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res['nb'];
    }
}










        




