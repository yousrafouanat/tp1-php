<?php
$dsn = 'mysql:host=mysql.istic.univ-rennes1.fr;dbname=base_rnguetsandza;charset=utf8';
$user = 'user_rnguetsandza';
$pass = 'passpass';

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connexion réussie";
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
?>
