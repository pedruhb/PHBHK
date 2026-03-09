		<?php if (!defined("PHB_HK")) die("Arquivo bloqueado."); ?>
		<!-- Main Footer-->
		<div class="main-footer text-center">
			<div class="container">
				<div class="row row-sm">
					<div class="col-md-12">
						<span>Copyright © <?= date('Y'); ?>
							<a href="#"><?= $config['NomeHotel']; ?></a>.
							<?= $lingua['footer-criado']; ?> <a href="https://discord.gg/xeK9EBrnaR">PHB</a>
							<?= $lingua['footer-direitos']; ?></span>
					</div>
				</div>
			</div>
		</div>
		<!--End Footer-->
		<!-- Global Confirmation Modal -->
		<div class="modal fade" id="globalConfirmModal" tabindex="-1" role="dialog" aria-labelledby="globalConfirmModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="globalConfirmModalLabel"><?= $lingua['generico-confirmacao'] ?? 'Confirmação'; ?></h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body" id="globalConfirmModalBody">
						<?= $lingua['generico-excluir-confirmacao']; ?>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal"><?= $lingua['generico-cancelar'] ?? 'Cancelar'; ?></button>
						<button type="button" class="btn btn-primary" id="globalConfirmBtn"><?= $lingua['generico-confirmar'] ?? 'Confirmar'; ?></button>
					</div>
				</div>
			</div>
		</div>