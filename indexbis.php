<?php
require_once('classes/Compte.php');
$login=$_GET['login'];
$pw=$_GET['password'];

$compte_de_test = new Compte($login,$pw);
echo  $compte_de_test->masquerLogin();
?>
