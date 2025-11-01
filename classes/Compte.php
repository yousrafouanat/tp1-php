<?php

class Compte implements JsonSerializable{ //*
    private $login;
    private $password;
    private static int $count = 0;

    // Constructeur
    public function __construct($login, $password) {
        $this->login = $login;
        $this->password = $password;
        self::$count++;
    }

    // Getters
    public function getLogin():string {
        return $this->login;
    }

    public function getPassword() {
        return $this->password;
    }

    // Setters
    public function setLogin($nouveauLogin) {
        $this->login = $nouveauLogin;
    }

    public function setPassword($nouveauPassword) {
        $this->password =$nouveauPassword;
    }


    // Méthode d'instance pour appliquer le masquage
    public function masquerLogin() {
        $loginMasque = $this->login;
        $taille = strlen($loginMasque);     // strlen(x) renvoit la longueur de la chaine x

        switch ($taille) {
            case 1:
                $loginMasque[0] = '*';
                break;
            case 2:
            case 3:
                $loginMasque[1] = '*';
                break;
            default:
                for ($i = 2; $i < $taille - 1; $i++) {      // de l'indice 2 a l'indice n-2 on masque les caractères
                    $loginMasque[$i] = '*';
                }
                break;
        }

        return $loginMasque;
    }

    // Conversion en tableau
    public function toArray() {
        return [
            'login' => $this->getLogin(),
            'password' => $this->getPassword()
        ];
    }

    // Méthode magique __toString
    public function __toString() {
        $loginMasque = $this->masquerLogin();
        return "compte : login = $loginMasque, password = {$this->getPassword()}";
    }

    // Vérification du mot de passe
    public function checkPassword($motDePasseAVerifier) {//* mot de passe stoker en clair dans l'objet uniquement
        return $motDePasseAVerifier===$this->password;  // compare le mot de passe en saisi et le mot de passe du compte
    }

    // Changement de mot de passe
    public function changePassword($nouveauMotDePasse) {
        if(Compte::isStrongPassword($nouveauMotDePasse)){
            $this->setPassword($nouveauMotDePasse);
        }
    }

    // Méthodes statiques supplémentaires

    public static function isValidLogin(string $login): bool {
        $caracteresAutorises = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+._-,';
        $longueur = strlen($login);
        $longueurCorrecte = ($longueur >= 3 && $longueur <= 20);

        for ($i = 0; $i < $longueur; $i++) {
            if (!str_contains($caracteresAutorises, $login[$i])) {
                return false;
            }
        }

        return $longueurCorrecte;
    }

    public static function isStrongPassword(string $pwd): bool {
        $longueur = strlen($pwd);
        $maj = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $min = 'abcdefghijklmnopqrstuvwxyz';
        $chiffres = '0123456789';

        $nbMaj =0;
        $nbMin =0; 
        $nbChiffres = 0;

        for ($i = 0; $i < $longueur; $i++) {
            if (str_contains($maj, $pwd[$i])){ $nbMaj++;}
            if (str_contains($min, $pwd[$i])){ $nbMin++;}
            if (str_contains($chiffres, $pwd[$i])){ $nbChiffres++;}
        }

        return ($longueur >= 8 && $nbMaj >= 1 && $nbMin >= 1 && $nbChiffres >= 1);
    }

    public static function fromArray(array $row): Compte {
        return new Compte($row['login'], $row['password']);
    }

    public static function count(): int {
        return self::$count;
    }

    public static function resetCounter() {
        self::$count = 0;
    }

    public static function cmpByLoginLen(Compte $a, Compte $b): int {
        $loginA = $a->getLogin();
        $loginB = $b->getLogin();
        $min = min(strlen($loginA), strlen($loginB));

        for ($i = 0; $i < $min; $i++) {
            if ($loginA[$i] !== $loginB[$i]) {
                return $i + 1;
            }
        }

        return 0;
    }

    
    //*
    public function jsonSerialize(){
        return $this->toArray();
    }

	/*
	static function main() {
    $c1 = new Compte('Ysra', 'abcd');
    $c2 = new Compte('Rdre', 'efg');

 
    $loginMasque = Compte::masquerLogin($c1->getLogin());

    // Conversion en tableau
    $tableau = $c1->toArray();

    echo "Login masqué : $loginMasque\n";
    echo "Version Tableau : ";
    print_r($tableau);
    
      $loginMasque = Compte::masquerLogin($c2->getLogin());
    // Conversion en tableau
    $tableau = $c2->toArray();

    // création  d'un compte à partir d’un tableau source
    $c3 = Compte::fromArray($tableau);

    echo "Login masqué : $loginMasque\n";
    echo "Version Tableau : ";
    print_r($tableau);



    // filtrage des logins invalides
    echo "Le login de $c1 est-il valide? : ".(Compte::isValidLogin($c1->getLogin())? "Oui":"Non");
    echo "Le login de $c2 est-il valide? : ".(Compte::isValidLogin($c2->getLogin())? "Oui":"Non");
    echo "Le login de $c3 est-il valide? : ".(Compte::isValidLogin($c3->getLogin())? "Oui":"Non");


    // tester les mots de passe :  
    echo "sndhj est-il un bon mot de passe?".(Compte::isValidLogin('sndhj')? "Oui":"Non");


    // Affichage du Json 
    echo json_encode($c3) ;
    echo json_encode($c2) ;
    echo json_encode($c1) ;


}*/
}

//Compte::main();
// Code de test (à ajouter si nécessaire)

?>
