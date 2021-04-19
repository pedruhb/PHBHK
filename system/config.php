<?php

if(!defined("PHB_HK")) die("Arquivo bloqueado."); 


$database['host'] = "localhost";
$database['porta'] = "3306";
$database['usuario']  = "root";
$database['senha']  = "92712296";
$database['db']  = "arcturus";

date_default_timezone_set("America/Sao_Paulo");

if(true){ /// Debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
}
$ok = 1;