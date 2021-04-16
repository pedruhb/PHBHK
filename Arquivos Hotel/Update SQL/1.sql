ALTER TABLE `phb_hk_permissoes`
	ADD COLUMN `gerenciamento_textos` ENUM('0','1') NULL DEFAULT '1',
	ADD COLUMN `gerenciamento_textos_editar` ENUM('0','1') NULL DEFAULT '1' AFTER `gerenciamento_textos`;
