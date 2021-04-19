<?php

if(!defined("PHB_HK")) die("Arquivo bloqueado."); 


$database['host'] = "localhost";
$database['porta'] = "3306";
$database['usuario']  = "USER DB";
$database['senha']  = "PASS DB";
$database['db']  = "NAME DB";

date_default_timezone_set("America/Sao_Paulo");

if(false){ /// Debug (use true para ativado e false para desativado)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
}
