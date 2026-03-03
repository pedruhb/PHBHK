<?php

if (!defined("PHB_HK"))
    die("Arquivo bloqueado.");

/**
 * Copie este arquivo para config.php e configure as credenciais do banco.
 * NUNCA commite config.php com credenciais reais no repositório.
 */

$database['host'] = "localhost";
$database['porta'] = "3306";
$database['usuario'] = "root";
$database['senha'] = "";
$database['db'] = "habstar";

date_default_timezone_set("America/Sao_Paulo");

$debug = false; /// true = desenvolvimento (exibe erros), false = produção (log em arquivo)
if ($debug) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    error_reporting(E_ALL);
}