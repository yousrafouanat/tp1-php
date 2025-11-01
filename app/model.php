<?php
    require_once '../db.php'; //   le ../ sert à indiquer que le fichier db.php est dans le repertoire parent 
    
    function existe(PDO $pdo, string $login, string $password): bool {
        $requete = "SELECT login,password FROM users WHERE login=:login"; // on recupère l'user qui a le bon login
        $stmt = $pdo->prepare($requete);
        $stmt->execute(["login"=> $login]);
        
        $ligne = $stmt->fetch(PDO::FETCH_ASSOC); // on recupère la premire ligne du résultat 

        if($ligne){  // si $ligne est un tableau associatif  on verifit que le mot de passe est correcte
            return password_verify( $password,$ligne['password']);
        }
        return false ;         // si on arrive à cette ligne c'est que fetch() à renvoyer false 
                                //car il n'a pas trouvé de ligne dans le résultat présent dans l'objet $stmt
    }
?>
