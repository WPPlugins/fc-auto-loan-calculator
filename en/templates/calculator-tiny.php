<!-- Copyright 2016-2026 AccurateCalculators.com -->

<div id="autoloan-wrap" class="ac-calc-wrap tiny">
	<!--see CSS vars for min-width and max-width for each calculator size.-->

	<!--calculator-->
	<div id="autoloan-plugin" class="accuratecalculators ac-calculator tiny" itemscope itemtype="https://schema.org/SoftwareApplication https://schema.org/WebApplication" itemid="https://accuratecalculators.com#AUTOLOANPLUGIN">
		<meta itemprop="name" content="<?php _e('Auto Loan Calculator Plugin for WordPress', 'fc-auto-loan-calculator'); ?>">
		<meta itemprop="description" content="<?php _e('This auto loan calculator plugin creates loan payment schedules with dates.', 'fc-auto-loan-calculator'); ?>">
		<meta itemprop="sameAs" content="<?php echo FC_AUTOLOAN_PLUGIN_HOMEPAGE; ?>">
		<meta itemprop="exampleOfWork" content="<?php echo FC_AUTOLOAN_DERIVATIVE_OF; ?>">
		<meta itemprop="downloadUrl" content="<?php echo FC_AUTOLOAN_DOWNLOAD_URL; ?>">
		<meta itemprop="softwareVersion" content="<?php echo FC_AUTOLOAN_VER; ?>">
		<meta itemprop="applicationCategory" content="Financial">
		<meta itemprop="operatingSystem" content="Any">
		<meta itemprop="browserRequirements" content="Requires Javascript and HTML5 support">
		<div itemprop="creator" itemscope itemtype="https://schema.org/Organization" itemid="https://accuratecalculators.com#organization">
			<link itemprop="url" href="https://accuratecalculators.com">
			<meta itemprop="name" content="AccurateCalculators.com">
			<div itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
				<link itemprop="url" href="https://accuratecalculators.com/wp-content/themes/accurate/imgs/AccurateCalculators.com-logo-large.png">
				<meta itemprop="width" content="255">
				<meta itemprop="height" content="299">
			</div>
		</div>
		<div itemprop="copyrightHolder" itemscope itemtype="https://schema.org/Organization" itemid="https://accuratecalculators.com#organization">
			<link itemprop="url" href="https://accuratecalculators.com">
			<meta itemprop="name" content="AccurateCalculators.com">
		</div>

		<!-- calculator title -->
		<!--auto loan calculator-->
		<h3 id="plugin-1" class="calc-name">
			<?php echo ((strtolower($add_link) == 'yes') ? '<a href="https://AccurateCalculators.com/auto-loan-calculator" target="_blank" data-bs-toggle="tooltip" data-bs-placement="right" title="' . esc_attr__('click for more features', 'fc-auto-loan-calculator') . '">' . $title . '</a>' : $title) ?>
		</h3>

		<!-- start calculator inputs -->
		<label class="label" for="edPrice-al"><?php _e('Car Price?', 'fc-auto-loan-calculator') ?>:</label>
		<input type="tel" inputmode="decimal" class="calc-control num" id="edPrice-al" maxlength="14" size="16" value=<?php echo $price ?>>

		<label class="label" for="edDwnPmt-al"><?php _e('Down Payment?', 'fc-auto-loan-calculator') ?>:</label>
		<input type="tel" inputmode="decimal" class="calc-control num" id="edDwnPmt-al" maxlength="14" size="16" value=<?php echo $dwn_pmt ?>>

		<label class="label" for="edPV-al"><?php _e('Loan Amount?', 'fc-auto-loan-calculator') ?>:</label>
		<input type="tel" inputmode="decimal" class="calc-control num" id="edPV-al" maxlength="14" size="16" value=<?php echo $loan_amt ?>>

		<div class="msg"><?php _e('Enter a "0" (zero) for one unknown value above.', 'fc-auto-loan-calculator') ?></div>

		<label class="label" for="edNumPmts-al"><?php _e('Months?', 'fc-auto-loan-calculator') ?> (#):</label>
		<input type="tel" inputmode="decimal" class="calc-control num" id="edNumPmts-al" maxlength="3" size="16" value=<?php echo $n_months ?>>

		<label class="label" for="edRate-al"><?php _e('Annual Interest Rate?', 'fc-auto-loan-calculator') ?>:</label>
		<input type="tel" inputmode="decimal" class="calc-control num" id="edRate-al" maxlength="8" size="16" value=<?php echo $rate ?>>

		<label class="label<?php echo strtolower($hide_payment_method) == 'yes' ? ' ac-hidden' : ''; ?>" for="selPmtMthd-al"><?php _e('Payment Due?', 'fc-auto-loan-calculator') ?>:</label>
		<select id="selPmtMthd-al" class="calc-control<?php echo strtolower($hide_payment_method) == 'yes' ? ' ac-hidden' : ''; ?>">
			<option value="0" selected="selected"><?php _e('Period End', 'fc-auto-loan-calculator') ?></option>
			<option value="1"><?php _e('Period Start', 'fc-auto-loan-calculator') ?></option>
		</select>

		<hr class="bar" />

		<label class="label" for="edPmt-al"><?php _e('Monthly Payment', 'fc-auto-loan-calculator') ?>:</label>
		<input type="tel" inputmode="decimal" class="calc-control num" id="edPmt-al" maxlength="14" size="16" disabled>

		<label class="label" for="edDwnPmtPct-al"><?php _e('Down Payment Pct.', 'fc-auto-loan-calculator') ?>:</label>
		<input type="tel" inputmode="decimal" class="calc-control num" id="edDwnPmtPct-al" maxlength="14" size="16" disabled>

		<label class="label" for="edInterest-al"><?php _e('Total Interest', 'fc-auto-loan-calculator') ?>:</label>
		<input type="tel" inputmode="decimal" class="calc-control num" id="edInterest-al" maxlength="14" size="16" disabled>

		<label class="label" for="edTotalPI-al"><?php _e('Total P & I', 'fc-auto-loan-calculator') ?>:</label>
		<input type="tel" inputmode="decimal" class="calc-control num" id="edTotalPI-al" maxlength="14" size="16" disabled>

		<!-- end auto loan calculator -->

		<!--buttons-->

		<!--buttons small-->
		<div class="btn-group abbreviated">
			<div class="btn-row">
				<button type="button" id="btnCalc-al" class="btn btn-primary btn-calculator" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php esc_attr_e('Calculate', 'fc-auto-loan-calculator') ?>" aria-label="<?php esc_attr_e('Calculate', 'fc-auto-loan-calculator') ?>"><?php _e('C', 'fc-auto-loan-calculator') ?></button>
				<button type="button" id="btnClear-al" class="btn btn-primary btn-calculator" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php esc_attr_e('Clear', 'fc-auto-loan-calculator') ?>" aria-label="<?php esc_attr_e('Clear', 'fc-auto-loan-calculator') ?>"><?php _e('Cl', 'fc-auto-loan-calculator') ?></button>
				<button type="button" id="btnPrint-al" class="btn btn-primary btn-calculator" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php esc_attr_e('Print', 'fc-auto-loan-calculator') ?>" aria-label="<?php esc_attr_e('Print', 'fc-auto-loan-calculator') ?>"><?php _e('P', 'fc-auto-loan-calculator') ?></button>
				<button type="button" id="btnHelp-al" class="btn btn-primary btn-calculator" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php esc_attr_e('Help', 'fc-auto-loan-calculator') ?>" aria-label="<?php esc_attr_e('Help', 'fc-auto-loan-calculator') ?>"><?php _e('H', 'fc-auto-loan-calculator') ?></button>
			</div>
			<div class="btn-row">
				<button type="button" id="btnSchedule-al" class="btn btn-primary btn-calculator" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php esc_attr_e('Schedule', 'fc-auto-loan-calculator') ?>" aria-label="<?php esc_attr_e('Schedule', 'fc-auto-loan-calculator') ?>"><?php _e('S', 'fc-auto-loan-calculator') ?></button>
				<button type="button" id="btnCharts-al" class="btn btn-primary btn-calculator" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php esc_attr_e('Charts', 'fc-auto-loan-calculator') ?>" aria-label="<?php esc_attr_e('Charts', 'fc-auto-loan-calculator') ?>"><?php _e('Ch', 'fc-auto-loan-calculator') ?></button>
			</div>
		</div>


		<div class="calc-footer">
			<span class="cr">
				©<?php echo date("Y"); ?>
				<?php if (strtolower($add_link) == 'yes'): ?>
					<a href="https://AccurateCalculators.com" target="_blank" data-bs-toggle="tooltip" data-bs-placement="right" title="(c) AccurateCalculators.com">
						&nbsp;AccurateCalculators.com
					</a>
				<?php else: ?>
					&nbsp;AccurateCalculators.com
				<?php endif; ?>
			</span>
			<span id="CCY-al" class="localization<?php echo strtolower($hide_intl_conventions) == 'yes' ? ' ac-hidden' : ''; ?>" data-bs-toggle="tooltip" data-bs-placement="right" title="<?php esc_attr_e('click to change currency or date format', 'fc-auto-loan-calculator') ?>" role="button">$ : mm/dd/yyyy</span>
		</div>

	</div>
	<!--calculator-->

	<?php $class = (strtolower($hide_resize) === "yes") ? 'zoomer ac-hidden' : 'zoomer'; ?>
	<div id="zoomer-al" class="<?php echo $class; ?>">
		<span id="shrink-al" class="minus cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="left" title="<?php esc_attr_e('Make me smaller.', 'fc-auto-loan-calculator') ?>"></span>
		<span id="original-al" class="cursor-pointer font-medium" role="button"><?php _e('Original Size', 'fc-auto-loan-calculator') ?></span>
		<span id="grow-al" class="plus cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="right" title="<?php esc_attr_e('Make me larger.', 'fc-auto-loan-calculator') ?>"></span>
	</div>


</div>
<!--ac-calc-wrap-->

<!--end loan calculator widget-->
<!--end tiny-->