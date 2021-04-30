		<?php if (!defined("PHB_HK")) die("Arquivo bloqueado."); ?>
		<!-- Sidemenu -->
		<div class="main-sidebar main-sidebar-sticky side-menu">
			<div class="sidemenu-logo">
				<a class="main-logo" href="/principal">
					<img src="/assets/img/brand/logo-light.png" class="header-brand-img desktop-logo" alt="logo">
					<img src="/assets/img/brand/icon-light.png" class="header-brand-img icon-logo" alt="logo">
					<img src="/assets/img/brand/logo.png" class="header-brand-img desktop-logo theme-logo" alt="logo">
					<img src="/assets/img/brand/icon.png" class="header-brand-img icon-logo theme-logo" alt="logo">
				</a>
			</div>
			<div class="main-sidebar-body">
				<ul class="nav">
					<li class="nav-header"><span class="nav-label"><?= $lingua['menu-titulo']; ?></span></li>
					<li class="nav-item">
						<a class="nav-link" href="/principal"><span class="shape1"></span><span class="shape2"></span><i class="ti-home sidemenu-icon"></i><span class="sidemenu-label"><?= $lingua['menu-principal']; ?></span></a>
					</li>
					<li class="nav-item">
						<a class="nav-link with-sub" href="#"><span class="shape1"></span><span class="shape2"></span><i class="mdi mdi-newspaper sidemenu-icon"></i><span class="sidemenu-label"><?= $lingua['menu-noticias']; ?></span><i class="angle fe fe-chevron-right"></i></a>
						<ul class="nav-sub">
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/noticia-escrever"><?= $lingua['menu-noticias-escrever']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/noticia-historico"><?= $lingua['menu-noticias-historico']; ?></a>
							</li>
						</ul>
					</li>
					<li class="nav-item">
						<a class="nav-link with-sub" href="#"><span class="shape1"></span><span class="shape2"></span><i class="fas fa-clipboard-list sidemenu-icon"></i><span class="sidemenu-label"><?= $lingua['menu-logs']; ?></span><i class="angle fe fe-chevron-right"></i></a>
						<ul class="nav-sub">
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/logs-conversas"><?= $lingua['menu-logs-conversasdequarto']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/logs-console"><?= $lingua['menu-logs-conversasprivadas']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/logs-staffs"><?= $lingua['menu-logs-comandosstaffs']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/logs-trocas"><?= $lingua['menu-logs-trocas']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/logs-raros"><?= $lingua['menu-logs-comprasderaros']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/logs-hk"><?= $lingua['menu-logs-paineldecontrole']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/logs-marketplace"><?= $lingua['menu-logs-feiralivre']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/logs-escolher"><?= $lingua['menu-logs-escolhermobis']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/logs-trocasdenome"><?= $lingua['menu-logs-trocasdenome']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/logs-comprasdequarto"><?= $lingua['menu-logs-comprasdequarto']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/logs-pay"><?= $lingua['menu-logs-pagamentos']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/logs-eventos"><?= $lingua['menu-logs-eventosrealizados']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/logs-login"><?= $lingua['menu-logs-login']; ?></a>
							</li>
						</ul>
					</li>
					<li class="nav-item">
						<a class="nav-link with-sub" href="#"><span class="shape1"></span><span class="shape2"></span><i class="fa fa-certificate sidemenu-icon"></i><span class="sidemenu-label"><?= $lingua['menu-emblemas']; ?></span><i class="angle fe fe-chevron-right"></i></a>
						<ul class="nav-sub">
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/emblema-hospedar"><?= $lingua['menu-emblemas-hospedar']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/emblema-hospedados"><?= $lingua['menu-emblemas-hospedados']; ?></a>
							</li>
						</ul>
					</li>

					<li class="nav-item">
						<a class="nav-link with-sub" href="#"><span class="shape1"></span><span class="shape2"></span><i class="fa fa-certificate sidemenu-icon"></i><span class="sidemenu-label"><?= $lingua['menu-reinstalacao']; ?></span><i class="angle fe fe-chevron-right"></i></a>
						<ul class="nav-sub">
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/reinstalar-cms"><?= $lingua['menu-reinstalar-cms']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/reinstalar-database"><?= $lingua['menu-reinstalar-db']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/reinstalar-emulador"><?= $lingua['menu-reinstalar-emulador']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/reinstalar-player-radio"><?= $lingua['menu-reinstalar-player-radio']; ?></a>
							</li>
						</ul>
					</li>

					<li class="nav-item">
						<a class="nav-link with-sub" href="#"><span class="shape1"></span><span class="shape2"></span><i class="fas fa-ban sidemenu-icon"></i><span class="sidemenu-label"><?= $lingua['menu-moderacao']; ?></span><i class="angle fe fe-chevron-right"></i></a>
						<ul class="nav-sub">
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/mod-filtro"><?= $lingua['menu-moderacao-filtro']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/mod-bans"><?= $lingua['menu-moderacao-banidos']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/mod-ip"><?= $lingua['menu-moderacao-contasip']; ?></a>
							</li>
						</ul>
					</li>
					<li class="nav-item">
						<a class="nav-link with-sub" href="#"><span class="shape1"></span><span class="shape2"></span><i class="fas fa-users sidemenu-icon"></i><span class="sidemenu-label"><?= $lingua['menu-usuarios']; ?></span><i class="angle fe fe-chevron-right"></i></a>
						<ul class="nav-sub">
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/usuarios-darcreditos"><?= $lingua['menu-usuarios-darcreditos']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/usuarios-online"><?= $lingua['menu-usuarios-usuarios-onlines']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/usuarios-staffs"><?= $lingua['menu-usuarios-staffs-onlines']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/usuarios-fakes"><?= $lingua['menu-usuarios-contas-fakes']; ?></a>
							</li>
						</ul>
					</li>
					<li class="nav-item">
						<a class="nav-link with-sub" href="#"><span class="shape1"></span><span class="shape2"></span><i class="fas fa-cogs sidemenu-icon"></i><span class="sidemenu-label"><?= $lingua['menu-gerenciamento']; ?></span><i class="angle fe fe-chevron-right"></i></a>
						<ul class="nav-sub">
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/gerenciamento-hospedarimagem"><?= $lingua['menu-gerenciamento-hospedar-imagem']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/gerenciamento-arquivos"><?= $lingua['menu-gerenciamento-gerenciar-arquivos']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/gerenciamento-emulador"><?= $lingua['menu-gerenciamento-gerenciar-emulador']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/gerenciamento-bancodedados"><?= $lingua['menu-gerenciamento-gerenciar-bancodedados']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/gerenciamento-permissoes"><?= $lingua['menu-gerenciamento-gerenciar-permissoes']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/gerenciamento-permissoespainel"><?= $lingua['menu-gerenciamento-gerenciar-permissoes-painel']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/gerenciamento-textos"><?= $lingua['menu-gerenciamento-gerenciar-textos']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/gerenciamento-catalogo-paginas"><?= $lingua['menu-gerenciamento-gerenciar-catalogo']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/gerenciamento-enviaralertastaff"><?= $lingua['menu-gerenciamento-alerta-staff']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/gerenciamento-addmobis"><?= $lingua['menu-gerenciamento-adicionar-mobis']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/gerenciamento-configuracoespainel"><?= $lingua['menu-gerenciamento-config-painel']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/gerenciamento-configuracoesemulador"><?= $lingua['menu-gerenciamento-config-emulador']; ?></a>
							</li>
						</ul>
					</li>
					<li class="nav-item">
						<a class="nav-link with-sub" href="#"><span class="shape1"></span><span class="shape2"></span><i class="fa fa-shopping-cart sidemenu-icon"></i><span class="sidemenu-label"><?= $lingua['menu-raros']; ?></span><i class="angle fe fe-chevron-right"></i></a>
						<ul class="nav-sub">
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/raros-adicionar"><?= $lingua['menu-raros-adicionar']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/raros-adicionados"><?= $lingua['menu-raros-adicionados']; ?></a>
							</li>
						</ul>
					</li>
					<li class="nav-item">
						<a class="nav-link with-sub" href="#"><span class="shape1"></span><span class="shape2"></span><i class="fa fa-line-chart sidemenu-icon"></i><span class="sidemenu-label"><?= $lingua['menu-relatorio']; ?></span><i class="angle fe fe-chevron-right"></i></a>
						<ul class="nav-sub">
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/relatorio-onlines"><?= $lingua['menu-relatorio-usuarios-online']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/relatorio-eventos"><?= $lingua['menu-relatorio-eventos-realizados']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/relatorio-eventosusuarios"><?= $lingua['menu-relatorio-eventos-realizados-usuario']; ?></a>
							</li>
						</ul>
					</li>
					<li class="nav-item">
						<a class="nav-link with-sub" href="#"><span class="shape1"></span><span class="shape2"></span><i class="fa fa-star sidemenu-icon"></i><span class="sidemenu-label"><?= $lingua['menu-vips']; ?></span><i class="angle fe fe-chevron-right"></i></a>
						<ul class="nav-sub">
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/vips-adicionar"><?= $lingua['menu-vips-adicionar']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/vips-usuarios"><?= $lingua['menu-vips-usuarios']; ?></a>
							</li>
							<li class="nav-sub-item">
								<a class="nav-sub-link" href="/vips-logs"><?= $lingua['menu-vips-logs']; ?></a>
							</li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
		<!-- End Sidemenu -->