<?php
// Check if the modal with ID "MSG" has already been rendered
if (fc_autoloan_claim_modal('MSG')) {
?>
	<!-- message modal -->
	<div class="modal ac-modal-plugin fade" id="MSG" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="msg-title" aria-hidden="true">
		<div class="modal-dialog modal-dialog-scrollable">
			<div class="modal-content ac-modal-content">
				<div class="modal-header">
					<h4 id="msg-title" class="modal-title">
						<?php _e('Message', 'fc-auto-loan-calculator') ?>
					</h4>

					<button type="button" class="ac-modal-close-text" data-bs-dismiss="modal" aria-label="Close">
						&#10005;
					</button>
				</div>
				<div id="msg-content" class="modal-body">

				</div>
				<div class="modal-footer">
					<button id="MSG_close" type="button" class="btn btn-primary px-8 py-2" data-bs-dismiss="modal">
						<?php _e('Close', 'fc-auto-loan-calculator') ?>
					</button>
				</div>
			</div>
		</div>
	</div>
	<!--end message modal -->
<?php
}
?>