<?php

define('PHB_HK', 1);

include $_SERVER['DOCUMENT_ROOT'].'/system/config.php';

/// Cria uma conexão com o banco de dados
try {
	$db = new PDO('mysql:host='.$database['host'].':'.$database['porta'].';dbname='.$database['db'].';charset=utf8', $database['usuario'], $database['senha']);
} catch (PDOException $e){
    die("Erro ao obter uma conexão com o servidor MySQL<br>".$e);
}

/// Obtém json dos dados (retorna array vazio se tabela não existir ou estiver vazia)
header('Content-Type: application/json; charset=utf-8');
$result = ['phbplugin_peak' => []];
try {
	$tabelaExiste = $db->query("SHOW TABLES LIKE 'graficos_phbplugin'")->rowCount() > 0;
	if ($tabelaExiste) {
		$stmt = $db->query("SELECT timestamp, onlines FROM graficos_phbplugin ORDER BY timestamp DESC LIMIT 500");
		while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
			$result['phbplugin_peak'][] = ['timestamp' => (int)$row['timestamp'], 'onlines' => (int)($row['onlines'] ?? 0)];
		}
		$result['phbplugin_peak'] = array_reverse($result['phbplugin_peak']);
	}
} catch (Exception $e) {}
die(json_encode($result));

?>