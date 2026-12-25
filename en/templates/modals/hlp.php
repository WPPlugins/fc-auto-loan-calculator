<?php
// Check if the modal with ID "HLP" has already been rendered
if (fc_autoloan_claim_modal('HLP')) {
?>
	<!-- user help modal -->
	<div class="modal ac-modal-plugin fade" id="HLP" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="hlp-title" aria-hidden="true">
		<div class="modal-dialog modal-dialog-scrollable">
			<div class="modal-content ac-modal-content">
				<div class="modal-header">
					<h4 id="hlp-title" class="modal-title">
						<?php _e('Help', 'fc-auto-loan-calculator') ?>
					</h4>

					<button type="button" class="ac-modal-close-text" data-bs-dismiss="modal" aria-label="Close">
						&#10005;
					</button>
				</div>
				<div id="hlp-content" class="modal-body hlp-content">

				</div>
				<div class="modal-footer">
					<button id="HLP_close" type="button" class="btn btn-primary px-8 py-2" data-bs-dismiss="modal">
						<?php _e('Close', 'fc-auto-loan-calculator') ?>
					</button>
				</div>
			</div>
		</div>
	</div>
	<!--end modals-->
<?php
}
?>