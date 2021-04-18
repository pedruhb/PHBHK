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

-- Copiando estrutura para tabela arcturus.phb_hk_settings
CREATE TABLE IF NOT EXISTS `phb_hk_settings` (
  `chave` varchar(50) DEFAULT 'Habbo',
  `valor` varchar(1000) DEFAULT 'Habbo',
  `descricao` varchar(500) DEFAULT 'Habbo'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Copiando dados para a tabela arcturus.phb_hk_settings: ~33 rows (aproximadamente)
/*!40000 ALTER TABLE `phb_hk_settings` DISABLE KEYS */;
INSERT INTO `phb_hk_settings` (`chave`, `valor`, `descricao`) VALUES
	('NomeHotel', 'Habbo', 'Nome do seu hotel, exemplo: Habbo'),
	('LinkHotel', 'https://habbo.com.br', 'Link do seu hotel, exemplo: https://habbo.com.br'),
	('Favicon', 'https://painel.grafx.me/assets/images/favicon.png', 'Link para o favicon do painel'),
	('WebsiteKeywords', 'admin template, admin dashboard, bootstrap dashboard template, bootstrap 4 admin template, codeigniter 4 admin panel, template codeigniter bootstrap, php, codeigniter, php framework, web template, html5 template, php code, php html, codeigniter 4, codeigniter mvc', 'Keywords para o head da página.'),
	('DiscordWebHookHKLog', 'https://discord.com/api/webhooks/828502265747996672/taeUO-CmvF-OO1v__rxx0FZIXIy-fxe5QdbjAs7FqplTBt-Q8QWKBDt6txUZQpYcPTRT', 'Link do Discord Webhook do canal de logs do painel, deixe em branco para desativado.'),
	('TemaHK', 'dark', 'Tema do painel de controle, escolha entre light e dark.'),
	('ClasseComandoEventAlert', 'EventAlertSocketCommand', 'Classe do comando de event alert, usado para calcular a quantidade no painel.'),
	('AvatarImageURL', 'https://habbo.com/habbo-imaging/avatarimage', 'Link de onde as imagens de avatares serão puxadas.'),
	('HotelRoomURL', 'https://habbo.com.br/room/%id%', 'Link de redirecionamento para quarto, variável: %id%'),
	('DiscordWebHookNews', 'https://discord.com/api/webhooks/828653290761748531/Q1ZcAFuNMfjUlasEoLJqAbei7YNLvFxvD5Hb_2fc2oJAaWYRy8yjquE4FdKBfxylzbAI', 'Link do Discord Webhook do canal de notificação de novas notícias, deixe em branco para desativado.'),
	('HotelNewsUrl', 'https://habbo.com.br/news/%id%', 'Link da página de notícias do seu hotel, variável: %id%.'),
	('PathIconesMobis', 'https://swf.habbografx.me/dcr/hof_furni/%classname%_icon.png', 'Link para o caminho dos ícones das mobílias, variável %classname%'),
	('NomeCurrency.5', 'Diamantes', 'Nome da Moeda.'),
	('NomeCurrency.103', 'GOTW', 'Nome da Moeda.'),
	('NomeCurrency.0', 'Duckets', 'Nome da Moeda.'),
	('NomeCurrency.-1', 'Créditos', 'Nome da Moeda.'),
	('CaminhoUploadEmblema', 'C:\\inetpub\\wwwroot\\swf\\teste\\', 'Com slash no final.'),
	('LinkEmblema', 'https://swf.grafx.me/c_images/album1584/%codigo%.gif', 'Link de onde o painel puxará os emblemas, variável %codigo%'),
	('AcessarContaUsuarioUrl', 'https://grafx.me/conta-usuario/%id%', 'Link que você acessa para iniciar uma sessão com a conta do usuário, variável %id%.'),
	('GroupBadgeURL', 'https://swf.grafx.me/habbo-imaging/badge/%imagerdata%', 'Linkpara emblema do grupo, variável %imagerdata%'),
	('PathIconesCatalogo', 'https://swf.habbografx.me/c_images/catalogue/icon_%id%.png', 'Link para icone do catalogo, variável %id%'),
	('SeasonalID', '103', 'ID do GOTW usado em seu hotel'),
	('CatalogPageLayouts', '\'default_3x3\',\'club_buy\',\'club_gift\',\'frontpage\',\'spaces\',\'recycler\',\'recycler_info\',\'recycler_prizes\',\'trophies\',\'plasto\',\'marketplace\',\'marketplace_own_items\',\'spaces_new\',\'soundmachine\',\'guilds\',\'guild_furni\',\'info_duckets\',\'info_rentables\',\'info_pets\',\'roomads\',\'single_bundle\',\'sold_ltd_items\',\'badge_display\',\'bots\',\'pets\',\'pets2\',\'pets3\',\'productpage1\',\'room_bundle\',\'recent_purchases\',\'default_3x3_color_grouping\',\'guild_forum\',\'vip_buy\',\'info_loyalty\',\'loyalty_vip_buy\',\'collectibles\',\'petcustomization\',\'frontpage_featured\'', 'Lista de layouts do catálogo separado por vírgula.'),
	('ArcturusRCONPort', '3001', 'Port do Rcon do emulador'),
	('ArcturusIP', '127.0.0.1', 'IP do emulador'),
	('MetodoTransferenciaArquivos', 'muf', 'ftp ou muf (move_uploaded_files)'),
	('FTP_IP', 'localhost', 'IP do servidor FTP.'),
	('FTP_USER', 'phb', 'Usuário do servidor FTP.'),
	('FTP_PASS', '123', 'Senha do servidor FTP.'),
	('LinkImagemHospedada', 'https://localhost/images/%nome%', 'URL da imagem que o painel hospeda.'),
	('CaminhoUploadImagem', 'C:\\Users\\pedro\\Documents\\GitHub\\teste\\', 'Com slash no final.'),
	('PasswordHash', 'phphash', 'md5 ou phphash'),
	('RanksVIP', '1,2,3,4', 'Separado por vírgulas.');
/*!40000 ALTER TABLE `phb_hk_settings` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IF(@OLD_FOREIGN_KEY_CHECKS IS NULL, 1, @OLD_FOREIGN_KEY_CHECKS) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
