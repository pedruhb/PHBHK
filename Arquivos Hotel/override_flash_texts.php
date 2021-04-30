<?php

$db["host"] = "localhost";
$db["port"] = "3306";
$db["user"] = "root"; 
$db["pass"] = "";
$db["db"] = "";

$PDO = new PDO('mysql:host='.$db["host"].';dbname='.$db["db"],$db["user"],$db["pass"]);
$pegaemblemas = $PDO->prepare("SELECT * FROM phb_hk_emblemas ORDER BY id");
$pegaemblemas->execute();
while($emblema = $pegaemblemas->fetch())
{
	echo 'badge_name_'.$emblema['codigo'].'='.stripslashes(utf8_decode($emblema['nome']));
	echo "\n";
	echo 'badge_desc_'.$emblema['codigo'].'='.stripslashes(utf8_decode($emblema['descricao']));
	echo "\n";
}
?>