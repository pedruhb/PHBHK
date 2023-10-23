<?php

header('Content-Type: application/json; charset=utf-8');

define('PHB_HK', 1);

include $_SERVER['DOCUMENT_ROOT'].'/system/config.php';

try {
	$PDO = new PDO('mysql:host='.$database['host'].':'.$database['porta'].';dbname='.$database['db'].';charset=utf8', $database['usuario'], $database['senha']);
} catch (PDOException $e){
    die("Erro ao obter uma conexão com o servidor MySQL<br>".$e);
}
$texts = [];

$pegaemblemas = $PDO->prepare("SELECT * FROM phb_hk_emblemas ORDER BY id");
$pegaemblemas->execute();
while ($emblema = $pegaemblemas->fetch()) {
	$texts['badge_name_' . $emblema['codigo']] = stripslashes($emblema['nome']);
	$texts['badge_desc_' . $emblema['codigo']] = stripslashes($emblema['descricao']);
}

die(json_encode($texts));

?>