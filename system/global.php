<?php

session_set_cookie_params([
    'lifetime' => 604800,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

define('PHB_HK', 1);

require_once $_SERVER['DOCUMENT_ROOT'].'/system/config.php';

/// Cria uma conexão com o banco de dados
try {
	$db = new PDO('mysql:host='.$database['host'].':'.$database['porta'].';dbname='.$database['db'].';charset=utf8', $database['usuario'], $database['senha'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e){
    die("Erro ao obter uma conexão com o servidor MySQL. Verifique as configurações em system/config.php");
}

/// Cria tabelas e dados iniciais ANTES de carregar a config (phb_hk_settings precisa existir)
require_once $_SERVER['DOCUMENT_ROOT'].'/system/classes/PHBDatabase.php';
PHBDatabase::CheckDB();

/// Obtém configurações extras do banco de dados na variável config (com cache de 60s)
$configCacheFile = sys_get_temp_dir() . '/phb_hk_config_' . md5($database['db'] ?? 'default') . '.cache';
$configCacheTime = 60;
if (file_exists($configCacheFile) && (time() - filemtime($configCacheFile)) < $configCacheTime) {
    $config = unserialize(file_get_contents($configCacheFile));
} else {
    $config = [];
    $getConfigs = $db->prepare("SELECT * FROM phb_hk_settings");
    $getConfigs->execute();
    while ($dbConfig = $getConfigs->fetch()) {
        $config[$dbConfig['chave']] = $dbConfig['valor'];
    }
    file_put_contents($configCacheFile, serialize($config));
}

function PHBClearConfigCache() {
    $dir = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR);
    foreach (glob($dir . DIRECTORY_SEPARATOR . 'phb_hk_config_*.cache') ?: [] as $f) @unlink($f);
}

/// Obtem dados do usuário na variável myUser
if(isset($_SESSION['id_painel'])){
    $getUser = $db->prepare("SELECT users.*, permissions.rank_name FROM users,permissions WHERE users.id = :id AND permissions.id = users.rank");
    $getUser->bindValue(":id", $_SESSION['id_painel']);
    $getUser->execute();
    $myUser = $getUser->fetch();
}

/// Carrega arquivo de linguagem
if($config['IdiomaHK'] == null || $config['IdiomaHK'] == "") $config['IdiomaHK'] = "pt";
require_once $_SERVER['DOCUMENT_ROOT'].'/system/linguas/'.$config['IdiomaHK'].'.php';

/// Carrega todas as classes (PHBDatabase já carregado acima)
foreach (glob($_SERVER['DOCUMENT_ROOT']."/system/classes/*.php") as $arquivo) {
    require_once $_SERVER['DOCUMENT_ROOT']."/system/classes/".basename($arquivo);
}

/// Verificação de VIP's vencidos
PHBVIP::VerificarVipsVencidos();
