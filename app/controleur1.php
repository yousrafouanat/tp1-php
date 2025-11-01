<?php
require_once '../classes/Compte.php';

if (
    isset($_POST['login'], $_POST['password']) &&
    !empty($_POST['login']) &&
    !empty($_POST['password'])
) {
    $compte = new Compte($_POST['login'], $_POST['password']);

    require_once 'model.php';

    if (existe($pdo, $compte->getLogin(), $compte->getPassword())) {
        header("Location: home.php");
        exit; 
    } else {
        header("Location: login.php?err=Identifiants invalides");
        exit;
    }
}
?>

