<?php
// Check if the modal with ID "RPT" has already been rendered
if (fc_autoloan_claim_modal('RPT')) {
?>
	<!-- report/schedule  -->
	<div class="modal ac-modal-plugin fade" id="RPT" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="rpt-title" aria-hidden="true">
		<!-- should not use .modal-dialog-centered as modal can get covered by ad at bottom of browser -->
		<div class="modal-dialog preview">
			<div class="modal-content ac-modal-content">
				<div class="modal-header">
					<h4 id="rpt-title" class="modal-title">
						<?php _e('Cash flow forecast...', 'fc-auto-loan-calculator') ?>
					</h4>
					<button type="button" class="ac-modal-close-text" data-bs-dismiss="modal" aria-label="Close">
						&#10005;
					</button>
				</div>
				<div class="modal-body report p-0 m-0">
					<iframe id="rptFrame" name="rptFrame" class="rpt-iframe w-full h-full" src="about:blank" title="rptFrame"></iframe>
				</div>
				<div class="modal-footer">
					<button id="RPT_cancel" type="button" class="btn btn-primary btn-primary-inverse px-8 py-2" data-bs-dismiss="modal">
						<?php _e('Close', 'fc-auto-loan-calculator') ?>
					</button>
				</div>
			</div>
		</div>
	</div>
	<!-- end report/schedule  -->
<?php
}
?>