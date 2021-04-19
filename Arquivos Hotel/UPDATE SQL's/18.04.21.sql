ALTER TABLE `phb_hk_permissoes`
	ADD COLUMN `gerenciamento_addmobis` ENUM('0','1') NULL DEFAULT '1' AFTER `vips_usuarios_remover`,
	DROP COLUMN `gerenciamento_baixarmobis`;


ALTER TABLE `phb_hk_settings`
	CHANGE COLUMN `chave` `chave` VARCHAR(50) NOT NULL DEFAULT 'Habbo' COLLATE 'latin1_swedish_ci' FIRST,
	ADD UNIQUE INDEX `chave` (`chave`);

INSERT INTO `phb_hk_settings` (`chave`, `valor`, `descricao`) VALUES ('SWFMobisPath', 'C:\\inetpub\\wwwroot\\teste\\hof_furni\\', 'Local onde o painel colocará mobis baixados.  COM SLASH /');
INSERT INTO `phb_hk_settings` (`chave`, `valor`, `descricao`) VALUES ('SWFGamedataFurnidataPath', 'C:\\inetpub\\wwwroot\\teste\\gamedata\\furnidata.xml', 'Caminho da furnidata.xml');
INSERT INTO `phb_hk_settings` (`chave`, `valor`, `descricao`) VALUES ('SWFMobisIconPath', 'C:\\inetpub\\wwwroot\\teste\\hof_furni\\icons\\', 'Local onde o painel colocará ícone de mobis baixados. COM SLASH /');
