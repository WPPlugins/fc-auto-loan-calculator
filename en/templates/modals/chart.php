<?php
// Check if the modal with ID "CHART" has already been rendered
if (fc_autoloan_claim_modal('CHART')) {
?>
	<!-- charts -->
	<div class="modal ac-modal-plugin fade" id="CHART" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="chart-title" aria-hidden="true">
		<!-- should not use .modal-dialog-centered as modal can get covered by ad at bottom of browser -->
		<div class="modal-dialog modal-dialog-scrollable preview">
			<div class="modal-content ac-modal-content">
				<div class="modal-header">
					<h4 id="chart-title" class="modal-title">
						<?php _e('Charts', 'fc-auto-loan-calculator') ?>
					</h4>

					<button type="button" class="ac-modal-close-text" data-bs-dismiss="modal" aria-label="Close">
						&#10005;
					</button>
				</div>
				<div class="modal-body charts p-0 m-0">

					<div class="chart-bar">
						<canvas id="canvas1" width="400" height="150" aria-label="Chart 1 - annual totals" role="img"></canvas>
					</div>

					<div class="chart-bar">
						<canvas id="canvas2" width="400" height="150" aria-label="Chart 2 - running totals" role="img"></canvas>
					</div>

					<div class="chart chart-pie">
						<canvas id="canvas3" width="400" height="150" aria-label="Chart 3 - totals" role="img"></canvas>
					</div>

				</div>
				<div class="modal-footer">
					<button id="CHART_close" type="button" class="btn btn-primary btn-primary-inverse px-8 py-2" data-bs-dismiss="modal">
						<?php _e('Close', 'fc-auto-loan-calculator') ?>
					</button>
				</div>
			</div>
		</div>
	</div>
	<!-- end charts -->
<?php
}
?>