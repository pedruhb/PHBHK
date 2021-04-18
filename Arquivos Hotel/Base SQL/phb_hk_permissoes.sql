-- --------------------------------------------------------
-- Servidor:                     127.0.0.1
-- Versão do servidor:           10.5.9-MariaDB - mariadb.org binary distribution
-- OS do Servidor:               Win64
-- HeidiSQL Versão:              11.0.0.5919
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;

-- Copiando estrutura para tabela arcturus.phb_hk_permissoes
CREATE TABLE IF NOT EXISTS `phb_hk_permissoes` (
  `id` int(11) DEFAULT NULL,
  `login` enum('0','1') DEFAULT '1',
  `noticia_escrever` enum('0','1') DEFAULT '1',
  `logs_login` enum('0','1') DEFAULT '1',
  `noticia_historico` enum('0','1') DEFAULT '1',
  `noticia_apagar` enum('0','1') DEFAULT '1',
  `noticia_editar` enum('0','1') DEFAULT '1',
  `logs_conversas` enum('0','1') DEFAULT '1',
  `logs_console` enum('0','1') DEFAULT '1',
  `gerenciamento_catalogo_paginas` enum('0','1') DEFAULT '1',
  `gerenciamento_catalogo_items` enum('0','1') DEFAULT '1',
  `gerenciamento_catalogo_paginas_apagar` enum('0','1') DEFAULT '1',
  `gerenciamento_hospedarimagem` enum('0','1') DEFAULT '1',
  `gerenciamento_catalogo_paginas_editar` enum('0','1') DEFAULT '1',
  `gerenciamento_catalogo_item_editar` enum('0','1') DEFAULT '1',
  `gerenciamento_catalogo_item_apagar` enum('0','1') DEFAULT '1',
  `gerenciamento_enviaralertastaff` enum('0','1') DEFAULT '1',
  `logs_comprasdequarto` enum('0','1') DEFAULT '1',
  `logs_pay` enum('0','1') DEFAULT '1',
  `logs_staffs` enum('0','1') DEFAULT '1',
  `logs_trocas` enum('0','1') DEFAULT '1',
  `logs_raros` enum('0','1') DEFAULT '1',
  `logs_hk` enum('0','1') DEFAULT '1',
  `logs_marketplace` enum('0','1') DEFAULT '1',
  `logs_escolhermobis` enum('0','1') DEFAULT '1',
  `logs_trocadenome` enum('0','1') DEFAULT '1',
  `logs_eventos` enum('0','1') DEFAULT '1',
  `emblema_hospedar` enum('0','1') DEFAULT '1',
  `emblema_hospedados` enum('0','1') DEFAULT '1',
  `emblema_editar` enum('0','1') DEFAULT '1',
  `emblema_apagar` enum('0','1') DEFAULT '1',
  `mod_filtro` enum('0','1') DEFAULT '1',
  `mod_filtro_adicionar` enum('0','1') DEFAULT '1',
  `mod_filtro_apagar` enum('0','1') DEFAULT '1',
  `mod_bans` enum('0','1') DEFAULT '1',
  `mod_bans_apagar` enum('0','1') DEFAULT '1',
  `mod_ip` enum('0','1') DEFAULT '1',
  `mod_contasip` enum('0','1') DEFAULT '1',
  `usuarios_buscar` enum('0','1') DEFAULT '1',
  `usuarios_emblemas` enum('0','1') DEFAULT '1',
  `usuarios_emblemas_apagar` enum('0','1') DEFAULT '1',
  `usuarios_quartos` enum('0','1') DEFAULT '1',
  `usuarios_editar` enum('0','1') DEFAULT '1',
  `usuarios_informacoes` enum('0','1') DEFAULT '1',
  `usuarios_editar_rank` enum('0','1') DEFAULT '1',
  `usuarios_online` enum('0','1') DEFAULT '1',
  `usuarios_staffs` enum('0','1') DEFAULT '1',
  `usuarios_inventario` enum('0','1') DEFAULT '1',
  `usuarios_items` enum('0','1') DEFAULT '1',
  `usuarios_grupos` enum('0','1') DEFAULT '1',
  `usuarios_ltds` enum('0','1') DEFAULT '1',
  `usuarios_fakes` enum('0','1') DEFAULT '1',
  `gerenciamento_arquivos` enum('0','1') DEFAULT '1',
  `gerenciamento_bancodedados` enum('0','1') DEFAULT '1',
  `gerenciamento_permissoes` enum('0','1') DEFAULT '1',
  `gerenciamento_permissoes_editar` enum('0','1') DEFAULT '1',
  `raros_adicionar` enum('0','1') DEFAULT '1',
  `raros_adicionados` enum('0','1') DEFAULT '1',
  `raros_adicionados_apagar` enum('0','1') DEFAULT '1',
  `raros_editar` enum('0','1') DEFAULT '1',
  `raros_apagar` enum('0','1') DEFAULT '1',
  `relatorio_onlines` enum('0','1') DEFAULT '1',
  `relatorio_quartos` enum('0','1') DEFAULT '1',
  `relatorio_eventos` enum('0','1') DEFAULT '1',
  `gerenciamento_textos` enum('0','1') DEFAULT '1',
  `gerenciamento_textos_editar` enum('0','1') DEFAULT '1',
  `vips_adicionar` enum('0','1') DEFAULT '1',
  `vips_usuarios` enum('0','1') DEFAULT '1',
  `vips_usuarios_editar` enum('0','1') DEFAULT '1',
  `vips_logs` enum('0','1') DEFAULT '1',
  `vips_usuarios_remover` enum('0','1') DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Copiando dados para a tabela arcturus.phb_hk_permissoes: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `phb_hk_permissoes` DISABLE KEYS */;
INSERT INTO `phb_hk_permissoes` (`id`, `login`, `noticia_escrever`, `logs_login`, `noticia_historico`, `noticia_apagar`, `noticia_editar`, `logs_conversas`, `logs_console`, `gerenciamento_catalogo_paginas`, `gerenciamento_catalogo_items`, `gerenciamento_catalogo_paginas_apagar`, `gerenciamento_hospedarimagem`, `gerenciamento_catalogo_paginas_editar`, `gerenciamento_catalogo_item_editar`, `gerenciamento_catalogo_item_apagar`, `gerenciamento_enviaralertastaff`, `logs_comprasdequarto`, `logs_pay`, `logs_staffs`, `logs_trocas`, `logs_raros`, `logs_hk`, `logs_marketplace`, `logs_escolhermobis`, `logs_trocadenome`, `logs_eventos`, `emblema_hospedar`, `emblema_hospedados`, `emblema_editar`, `emblema_apagar`, `mod_filtro`, `mod_filtro_adicionar`, `mod_filtro_apagar`, `mod_bans`, `mod_bans_apagar`, `mod_ip`, `mod_contasip`, `usuarios_buscar`, `usuarios_emblemas`, `usuarios_emblemas_apagar`, `usuarios_quartos`, `usuarios_editar`, `usuarios_informacoes`, `usuarios_editar_rank`, `usuarios_online`, `usuarios_staffs`, `usuarios_inventario`, `usuarios_items`, `usuarios_grupos`, `usuarios_ltds`, `usuarios_fakes`, `gerenciamento_arquivos`, `gerenciamento_bancodedados`, `gerenciamento_permissoes`, `gerenciamento_permissoes_editar`, `raros_adicionar`, `raros_adicionados`, `raros_adicionados_apagar`, `raros_editar`, `raros_apagar`, `relatorio_onlines`, `relatorio_quartos`, `relatorio_eventos`, `gerenciamento_textos`, `gerenciamento_textos_editar`, `vips_adicionar`, `vips_usuarios`, `vips_usuarios_editar`, `vips_logs`, `vips_usuarios_remover`) VALUES
	(17, '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1');
/*!40000 ALTER TABLE `phb_hk_permissoes` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IF(@OLD_FOREIGN_KEY_CHECKS IS NULL, 1, @OLD_FOREIGN_KEY_CHECKS) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
