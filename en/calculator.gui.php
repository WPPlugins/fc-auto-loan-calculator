<?php

// default max-width: 440px, medium: 340px, small: 290px, tiny: 150px


if ($brand_name != '' && strtolower($add_link) == 'yes') {
	$title = $brand_name . "<br>Auto Loan Calculator";
} else {
	$title = "Auto Loan Calculator";
}

$intl_conventions = 'yes'; // will international conventions modal be available to users?


// rather than using exclusively a CSS solution for setting size, PHP is used as well
// so that the text displayed can vary
if (strtolower($size) == 'tiny'){
?>



<!-- Copyright 2016 financial-calculators.com -->

<div id="autoloan-wrap" class="calc-wrap tiny">
	<!--default max-width: 440px, medium: 340px, small: 290px, tiny: 150px-->

	<!--calculator-->
	<form id="autoloan-plugin" class="financial-calculators calculator">

		<!-- calculator title -->
		<!--auto loan calculator-->
		<!--			<div class="calc-name"><?php // echo ((strtolower($add_link) == 'yes') ? '<a href="https://financial-calculators.com/auto-loan-calculator" target="_blank" data-toggle="tooltip" data-placement="right" title="click for more advanced calculator by financial-calculators.com">' . $title . '</a>' : $title) ?></div>-->

		<div class="calc-name">
			<?php echo $title ?>
		</div>

		<!-- start calculator inputs -->

		<div class="control-group">
			<label class="label" for="edPrice-al">Price of Car?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edPrice-al" maxlength="14" size="16" value=<?php echo $price ?>>
			</div>
		</div>

		<div class="control-group">
			<label class="label" for="edDwnPmt-al">Down Payment?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edDwnPmt-al" maxlength="14" size="16" value=<?php echo $dwn_pmt ?>>
			</div>
		</div>

		<div class="control-group">
			<label class="label" for="edPV-al">Amount of Loan?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edPV-al" maxlength="14" size="16" value=<?php echo $loan_amt ?>>
			</div>
		</div>

		<div class="control-group tail-md">
			<div class="msg">Enter a &quot;0&quot; (zero) for one unknown value above.</div>
		</div>


		<div class="control-group">
			<label class="label" for="edNumPmts-al">Months? (#):</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edNumPmts-al" maxlength="3" size="16" value=<?php echo $n_months ?>>
			</div>
		</div>


		<div class="control-group">
			<label class="label" for="edRate-al">Annual Interest Rate?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edRate-al" maxlength="8" size="16" value=<?php echo $rate ?>>
			</div>
		</div>


		<div class="control-group">
			<label class="label" for="selPmtMthd-al">Payment Due?:</label>

			<div class="wrapper">
				<select id="selPmtMthd-al" class="calc-control">
					<option value="0" selected="selected">Period End</option>
					<option value="1">Period Start</option>
				</select>
			</div>
		</div>


		<hr class="bar" />


		<div class="control-group">
			<label class="label">Monthly Payment:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edPmt-al" maxlength="14" size="16" disabled>
			</div>
		</div>


		<div class="control-group">
			<label class="label">Down Payment Pct.:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edDwnPmtPct-al" maxlength="14" size="16" disabled>
			</div>
		</div>


		<div class="control-group">
			<label class="label">Total Interest:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edInterest-al" maxlength="14" size="16" disabled>
			</div>
		</div>

		<div class="control-group tail-md">
			<label class="label">Total P &amp; I:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edTotalPI-al" maxlength="14" size="16" disabled>
			</div>
		</div>

		<!-- end auto loan calculator -->

		<!--buttons-->

		<!--buttons small-->
		<div class="btn-group">
			<div class="btn-row">
				<div class="btn-wrapper-4"><button type="button" id="btnCalc-al" class="btn btn-primary btn-calculator" data-toggle="tooltip" data-placement="bottom" title="calc">C</button></div>
				<div class="btn-wrapper-4"><button type="button" id="btnClear-al" class="btn btn-primary btn-calculator" data-toggle="tooltip" data-placement="bottom" title="clear">Cl</button></div>
				<div class="btn-wrapper-4"><button type="button" id="btnPrint-al" class="btn btn-primary btn-calculator" data-toggle="tooltip" data-placement="bottom" title="print">P</button></div>
				<div class="btn-wrapper-4"><button type="button" id="btnHelp-al" class="btn btn-primary btn-calculator" data-toggle="tooltip" data-placement="bottom" title="help">H</button></div>
			</div>
			<div class="btn-row">
				<div class="btn-wrapper-2"><button type="button" id="btnSchedule-al" class="btn btn-primary btn-calculator" data-toggle="tooltip" data-placement="bottom" title="schedule">S</button></div>
				<div class="btn-wrapper-2"><button type="button" id="btnCharts-al" class="btn btn-primary btn-calculator" data-toggle="tooltip" data-placement="bottom" title="charts">Ch</button></div>
			</div>
		</div>

		<div class="calc-footer">
			<span class="cr">©<?php echo date("Y"); ?>
				<?php echo ((strtolower($add_link) == 'yes') ? ' <a href="https://financial-calculators.com" target="_blank" data-toggle="tooltip" data-placement="right" title="click for more advanced calculator by financial-calculators.com">financial-calculators.com</a>, all rights reserved' : ' financial-calculators.com, all rights reserved') ?>
			</span>
			<?php if (strtolower($intl_conventions) == 'yes'){ ?>
				<span id="CCY-al" class="localization" data-toggle="tooltip" data-placement="right" title="click to change currency or date format">$ : mm/dd/yyyy</span>
			<?php } ?>
		</div>

	</form>
	<!--calculator-->

	<div id="zoomer-al" <?php echo ((strtolower($hide_resize)==='yes' ) ? 'class="zoomer hidden"' : 'class="zoomer"' ) ?>>
		<span id="shrink-al" class="flaticon-minussign7" data-toggle="tooltip" data-placement="left" title="Make me smaller."></span>
		<span id="original-al">&nbsp;&nbsp;Original Size&nbsp;&nbsp;</span>
		<span id="grow-al" class="flaticon-add73" data-toggle="tooltip" data-placement="right" title="Make me larger."></span>
	</div>


</div>
<!--calc-wrap-->

<!--end loan calculator widget-->
<!--end tiny-->


<?php
} elseif(strtolower($size) == "small"){
?>
<!-- Copyright 2016 financial-calculators.com -->

<div id="autoloan-wrap" class="calc-wrap small">
	<!--default max-width: 440px, medium: 340px, small: 290px, tiny: 150px-->
	<!--calculator-->
	<form id="autoloan-plugin" class="financial-calculators calculator">

		<!-- calculator title -->
		<!--auto loan calculator-->
		<div class="calc-name">
			<?php echo $title ?>
		</div>

		<!-- start calculator inputs -->

		<div class="control-group">
			<label class="label" for="edPrice-al">Price of Car?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edPrice-al" maxlength="14" size="16" value=<?php echo $price ?>>
			</div>
		</div>

		<div class="control-group">
			<label class="label" for="edDwnPmt-al">Down Payment?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edDwnPmt-al" maxlength="14" size="16" value=<?php echo $dwn_pmt ?>>
			</div>
		</div>

		<div class="control-group">
			<label class="label" for="edPV-al">Loan Amount?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edPV-al" maxlength="14" size="16" value=<?php echo $loan_amt ?>>
			</div>
		</div>

		<div class="control-group">
			<div class="msg">Enter a &quot;0&quot; (zero) for one unknown value above.</div>
		</div>


		<div class="control-group">
			<label class="label" for="edNumPmts-al">Months? (#):</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edNumPmts-al" maxlength="3" size="16" value=<?php echo $n_months ?>>
			</div>
		</div>


		<div class="control-group">
			<label class="label" for="edRate-al">Interest Rate?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edRate-al" maxlength="8" size="16" value=<?php echo $rate ?>>
			</div>
		</div>


		<div class="control-group">
			<label class="label" for="selPmtMthd-al">Payment Method?:</label>

			<div class="wrapper">
				<select id="selPmtMthd-al" class="calc-control">
					<option value="0" selected="selected">End-of-Period</option>
					<option value="1">Start-of-Period</option>
				</select>
			</div>
		</div>


		<hr class="bar" />


		<div class="control-group">
			<label class="label">Payment Amount:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edPmt-al" maxlength="14" size="16" disabled>
			</div>
		</div>


		<div class="control-group">
			<label class="label">Down Payment Pct:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edDwnPmtPct-al" maxlength="14" size="16" disabled>
			</div>
		</div>


		<div class="control-group">
			<label class="label">Total Interest:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edInterest-al" maxlength="14" size="16" disabled>
			</div>
		</div>

		<div class="control-group tail-md">
			<label class="label">Total P &amp; I:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edTotalPI-al" maxlength="14" size="16" disabled>
			</div>
		</div>

		<!-- end auto loan calculator -->



		<!--buttons-->

		<!--buttons small-->
		<div class="btn-group">
			<div class="btn-row">
				<div class="btn-wrapper-4"><button type="button" id="btnCalc-al" class="btn btn-primary btn-calculator">Calc</button></div>
				<div class="btn-wrapper-4"><button type="button" id="btnClear-al" class="btn btn-primary btn-calculator">Clear</button></div>
				<div class="btn-wrapper-4"><button type="button" id="btnPrint-al" class="btn btn-primary btn-calculator">Print</button></div>
				<div class="btn-wrapper-4"><button type="button" id="btnHelp-al" class="btn btn-primary btn-calculator">Help</button></div>
			</div>
			<div class="btn-row">
				<div class="btn-wrapper-2"><button type="button" id="btnSchedule-al" class="btn btn-primary btn-calculator">Schedule</button></div>
				<div class="btn-wrapper-2"><button type="button" id="btnCharts-al" class="btn btn-primary btn-calculator">Charts</button></div>
			</div>
		</div>


		<div class="calc-footer">
<span class="cr">©<?php echo date("Y"); ?><?php echo ((strtolower($add_link) == 'yes') ? ' <a href="https://financial-calculators.com" target="_blank" data-toggle="tooltip" data-placement="right" title="click for more advanced calculator by financial-calculators.com">financial-calculators.com</a>, all rights reserved' : ' financial-calculators.com, all rights reserved') ?></span><?php if (strtolower($intl_conventions) == 'yes'){ ?><span id="CCY-al" class="localization" data-toggle="tooltip" data-placement="right" title="click to change currency or date format">$ : mm/dd/yyyy</span><?php } ?>
		</div>

	</form>
	<!--calculator-->

	<div id="zoomer-al" <?php echo ((strtolower($hide_resize)==='yes' ) ? 'class="zoomer hidden"' : 'class="zoomer"' ) ?>>
		<span id="shrink-al" class="flaticon-minussign7" data-toggle="tooltip" data-placement="left" title="Make me smaller."></span>
		<span id="original-al">&nbsp;&nbsp;Original Size&nbsp;&nbsp;</span>
		<span id="grow-al" class="flaticon-add73" data-toggle="tooltip" data-placement="right" title="Make me larger."></span>
	</div>

</div>
<!--calc-wrap-->

<!--end loan calculator widget-->
<!--end small-->


<?php
} elseif(strtolower($size) == "medium"){
?>
<!-- Copyright 2016 financial-calculators.com -->

<div id="autoloan-wrap" class="calc-wrap medium">
	<!--default max-width: 440px, medium: 340px, small: 290px, tiny: 150px-->

	<!--calculator-->
	<form id="autoloan-plugin" class="financial-calculators calculator">

		<!-- calculator title -->
		<!--auto loan calculator-->
		<div class="calc-name">
			<?php echo $title ?>
		</div>


		<!-- start calculator inputs -->
		<div class="control-group">
			<label class="label" for="edPrice-al">Price of Auto?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edPrice-al" maxlength="14" size="16" value=<?php echo $price ?>>
			</div>
		</div>

		<div class="control-group">
			<label class="label" for="edDwnPmt-al">Down Payment?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edDwnPmt-al" maxlength="14" size="16" value=<?php echo $dwn_pmt ?>>
			</div>
		</div>

		<div class="control-group">
			<label class="label" for="edPV-al">Amount of Loan?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edPV-al" maxlength="14" size="16" value=<?php echo $loan_amt ?>>
			</div>
		</div>

		<div class="control-group">
			<div class="msg">Enter a &quot;0&quot; (zero) for one unknown value above.</div>
		</div>


		<div class="control-group">
			<label class="label" for="edNumPmts-al">Number of Months?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edNumPmts-al" maxlength="3" size="16" value=<?php echo $n_months ?>>
			</div>
		</div>


		<div class="control-group">
			<label class="label" for="edRate-al">Annual Interest Rate?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edRate-al" maxlength="8" size="16" value=<?php echo $rate ?>>
			</div>
		</div>


		<div class="control-group">
			<label class="label" for="selPmtMthd-al">Payment Method?:</label>

			<div class="wrapper">
				<select id="selPmtMthd-al" class="calc-control">
					<option value="0" selected="selected">End-of-Period</option>
					<option value="1">Start-of-Period</option>
				</select>
			</div>
		</div>



		<hr class="bar" />


		<div class="control-group">
			<label class="label">Payment Amount:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edPmt-al" maxlength="14" size="16" disabled>
			</div>
		</div>


		<div class="control-group">
			<label class="label">Down Payment Pct.:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edDwnPmtPct-al" maxlength="14" size="16" disabled>
			</div>
		</div>


		<div class="control-group">
			<label class="label">Total Interest:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edInterest-al" maxlength="14" size="16" disabled>
			</div>
		</div>

		<div class="control-group tail-md">
			<label class="label">Total P &amp; I:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edTotalPI-al" maxlength="14" size="16" disabled>
			</div>
		</div>

		<!-- end auto loan calculator -->

		<!--buttons-->
		<div class="btn-group">
			<div class="btn-row">
				<div class="btn-wrapper-4"><button type="button" id="btnCalc-al" class="btn btn-primary btn-calculator">Calc</button></div>
				<div class="btn-wrapper-4"><button type="button" id="btnClear-al" class="btn btn-primary btn-calculator">Clear</button></div>
				<div class="btn-wrapper-4"><button type="button" id="btnPrint-al" class="btn btn-primary btn-calculator">Print</button></div>
				<div class="btn-wrapper-4"><button type="button" id="btnHelp-al" class="btn btn-primary btn-calculator">Help</button></div>
			</div>
			<div class="btn-row">
				<div class="btn-wrapper-2"><button type="button" id="btnSchedule-al" class="btn btn-primary btn-calculator">Schedule</button></div>
				<div class="btn-wrapper-2"><button type="button" id="btnCharts-al" class="btn btn-primary btn-calculator">Charts</button></div>
			</div>
		</div>


		<div class="calc-footer">
<span class="cr">©<?php echo date("Y"); ?><?php echo ((strtolower($add_link) == 'yes') ? ' <a href="https://financial-calculators.com" target="_blank" data-toggle="tooltip" data-placement="right" title="click for more advanced calculator by financial-calculators.com">financial-calculators.com</a>, all rights reserved' : ' financial-calculators.com, all rights reserved') ?></span><?php if (strtolower($intl_conventions) == 'yes'){ ?><span id="CCY-al" class="localization" data-toggle="tooltip" data-placement="right" title="click to change currency or date format">$ : mm/dd/yyyy</span><?php } ?>
		</div>

	</form>
	<!--calculator-->

	<div id="zoomer-al" <?php echo ((strtolower($hide_resize)==='yes' ) ? 'class="zoomer hidden"' : 'class="zoomer"' ) ?>>
		<span id="shrink-al" class="flaticon-minussign7" data-toggle="tooltip" data-placement="left" title="Make me smaller."></span>
		<span id="original-al">&nbsp;&nbsp;Original Size&nbsp;&nbsp;</span>
		<span id="grow-al" class="flaticon-add73" data-toggle="tooltip" data-placement="right" title="Make me larger."></span>
	</div>

</div>
<!--calc-wrap-->

<!--end loan calculator widget-->
<!--end medium-->



<?php
}else{
?>

<!-- default size - large -->
<!-- Copyright 2016 financial-calculators.com -->

<div id="autoloan-wrap" class="calc-wrap large">
	<!--default max-width: 440px, medium: 340px, small: 290px, tiny: 150px-->

	<!--calculator-->
	<form id="autoloan-plugin" class="financial-calculators calculator">

		<!-- calculator title -->
		<!--auto loan calculator-->
		<div class="calc-name">
			<?php echo $title ?>
		</div>


		<!-- start calculator inputs -->

		<div class="control-group">
			<label class="label" for="edPrice-al">Price of Car?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edPrice-al" maxlength="14" size="16" value=<?php echo $price ?>>
			</div>
		</div>

		<div class="control-group">
			<label class="label" for="edDwnPmt-al">Down Payment Amount?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edDwnPmt-al" maxlength="14" size="16" value=<?php echo $dwn_pmt ?>>
			</div>
		</div>

		<div class="control-group">
			<label class="label" for="edPV-al">Amount of Loan?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edPV-al" maxlength="14" size="16" value=<?php echo $loan_amt ?>>
			</div>
		</div>

		<div class="control-group">
			<div class="msg">Enter a &quot;0&quot; (zero) for one unknown value above.</div>
		</div>


		<div class="control-group">
			<label class="label" for="edNumPmts-al">Number of Months? (#):</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edNumPmts-al" maxlength="3" size="16" value=<?php echo $n_months ?>>
			</div>
		</div>


		<div class="control-group">
			<label class="label" for="edRate-al">Annual Interest Rate?:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edRate-al" maxlength="8" size="16" value=<?php echo $rate ?>>
			</div>
		</div>



		<div class="control-group">
			<label class="label" for="selPmtMthd-al">Payment Method?:</label>

			<div class="wrapper">
				<select id="selPmtMthd-al" class="calc-control">
					<option value="0" selected="selected">End-of-Period</option>
					<option value="1">Start-of-Period</option>
				</select>
			</div>
		</div>



		<hr class="bar" />


		<div class="control-group">
			<label class="label">Payment Amount:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edPmt-al" maxlength="14" size="16" disabled>
			</div>
		</div>


		<div class="control-group">
			<label class="label">Down Payment Percent:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edDwnPmtPct-al" maxlength="14" size="16" disabled>
			</div>
		</div>


		<div class="control-group">
			<label class="label">Total Interest:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edInterest-al" maxlength="14" size="16" disabled>
			</div>
		</div>

		<div class="control-group tail-md">
			<label class="label">Total Principal &amp; Interest:</label>
			<div class="wrapper">
				<input type="text" class="calc-control num" id="edTotalPI-al" maxlength="14" size="16" disabled>
			</div>
		</div>

		<!-- end auto loan calculator -->



		<!--buttons-->

		<div class="btn-group">
			<div class="btn-row">
				<div class="btn-wrapper-4"><button type="button" id="btnCalc-al" class="btn btn-primary btn-calculator">Calc</button></div>
				<div class="btn-wrapper-4"><button type="button" id="btnClear-al" class="btn btn-primary btn-calculator">Clear</button></div>
				<div class="btn-wrapper-4"><button type="button" id="btnPrint-al" class="btn btn-primary btn-calculator">Print</button></div>
				<div class="btn-wrapper-4"><button type="button" id="btnHelp-al" class="btn btn-primary btn-calculator">Help</button></div>
			</div>
			<div class="btn-row">
				<div class="btn-wrapper-2"><button type="button" id="btnSchedule-al" class="btn btn-primary btn-calculator">Payment Schedule</button></div>
				<div class="btn-wrapper-2"><button type="button" id="btnCharts-al" class="btn btn-primary btn-calculator">Charts</button></div>
			</div>
		</div>


		<div class="calc-footer">
<span class="cr">©<?php echo date("Y"); ?><?php echo ((strtolower($add_link) == 'yes') ? ' <a href="https://financial-calculators.com" target="_blank" data-toggle="tooltip" data-placement="right" title="click for more advanced calculator by financial-calculators.com">financial-calculators.com</a>, all rights reserved' : ' financial-calculators.com, all rights reserved') ?></span><?php if (strtolower($intl_conventions) == 'yes'){ ?><span id="CCY-al" class="localization" data-toggle="tooltip" data-placement="right" title="click to change currency or date format">$ : mm/dd/yyyy</span><?php } ?>
		</div>

	</form>
	<!--calculator-->

	<div id="zoomer-al" <?php echo ((strtolower($hide_resize)==='yes' ) ? 'class="zoomer hidden"' : 'class="zoomer"' ) ?>>
		<span id="shrink-al" class="flaticon-minussign7" data-toggle="tooltip" data-placement="left" title="Make me smaller."></span>
		<span id="original-al">&nbsp;&nbsp;Original Size&nbsp;&nbsp;</span>
		<span id="grow-al" class="flaticon-add73" data-toggle="tooltip" data-placement="right" title="Make me larger."></span>
	</div>

</div>
<!--calc-wrap-->

<!--end loan calculator widget-->
<!--end default/large-->


<?php
};  // if
?>

<!-- below included with all calculator layouts -->


<!-- HELP TEXT -->
<div class="fc-widget">
	<div class="hShow hidden">
		<div id="hText-autoloan">
			<h2>Auto Loan Calculator Help</h2>
			<p>Use this calculator to calculate loan details when the down payment is expressed as an amount.</p>
			<p>Unlike a general loan calculator, this calculator allows for two unknown values. In addition to solving for the monthly payment amount, it will also calculate the &quot;Price of the Car&quot;, the &quot;Down Payment Amount&quot; or the &quot;Amount of the Loan&quot;. Just enter a &quot;0&quot; (zero) for one of the three values and provide the other two.</p>
			<p>Note that the calculator calculates what percentage the down payment is of the price of the car. This is handy when a lender requires a borrower to provide a minimum percentage cash deposit.</p>
			<p class="tail">The term (duration) of the loan is expressed as a number of months.</p>
			<ul class="mono tail">
				<li>&nbsp;60 months = &nbsp;5 years</li>
				<li>120 months = 10 years</li>
				<li>180 months = 15 years</li>
				<li>240 months = 20 years</li>
				<li class="tail">360 months = 30 years</li>
			</ul>
			<p>If you need the ability to print the amortization schedule, or more flexibility such as selecting different payment or compounding frequencies or the ability to calculate term or interest rate, please see the auto loan calculator here: <b>https://financial-calculators.com/auto-loan-calculator</b></p>
		</div>
	</div>
</div>
<!--- end of help text -->

<?php
if (strtolower($intl_conventions) == 'yes'){
?>


<!-- start dialog code -->
<div id="fc-modals" class="fc-modals">

	<!-- currency date options -->
	<div class="modal fade" id="CURRENCYDATE" role="dialog" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header bg-modal">
					<h4 class="modal-title">Currency and Date Conventions</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span class="sym" aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="modal-group modal-group-narrow">
						<form class="financial-calculators tail-md">

							<div class="control-group">
								<div class="control-group-inside">
									<label class="label" for="ccyUSD">
										<input type="radio" name="ccy_grp" id="ccyUSD">$1,234.56</label>
								</div>
								<div class="control-group-inside">
									<label class="label" for="ccyUSD2">
										<input type="radio" name="ccy_grp" id="ccyUSD2">$1.234,56</label>
								</div>
							</div>

							<div class="control-group">
								<div class="control-group-inside">
									<label class="label" for="ccyGBH">
										<input type="radio" name="ccy_grp" id="ccyGBH">£1,234.56</label>
								</div>
								<div class="control-group-inside">
									<label class="label" for="ccyNone">
										<input type="radio" name="ccy_grp" id="ccyNone">1,234.56</label>
								</div>
							</div>

							<div class="control-group">
								<div class="control-group-inside">
									<label class="label" for="ccyEUR1">
										<input type="radio" name="ccy_grp" id="ccyEUR1">€1,234.56</label>
								</div>
								<div class="control-group-inside">
									<label class="label" for="ccyEUR2">
										<input type="radio" name="ccy_grp" id="ccyEUR2">€1.234,56</label>
								</div>
							</div>

							<div class="control-group">
								<div class="control-group-inside">
									<label class="label" for="ccyEUR3">
										<input type="radio" name="ccy_grp" id="ccyEUR3">1
										234,56 €</label>
								</div>
								<div class="control-group-inside">
									<label class="label" for="ccyEUR4">
										<input type="radio" name="ccy_grp" id="ccyEUR4">1.234,56
										€</label>
								</div>
							</div>

							<div class="control-group">
								<div class="control-group-inside">
									<label class="label" for="ccyRND">
										<input type="radio" name="ccy_grp" id="ccyRND">R1
										234.56</label>
								</div>
								<div class="control-group-inside">
									<label class="label" for="ccyNOK">
										<input type="radio" name="ccy_grp" id="ccyNOK">kr1
										234,56</label>
								</div>
							</div>

							<div class="control-group">
								<div class="control-group-inside">
									<label class="label" for="ccyNGN">
										<input type="radio" name="ccy_grp" id="ccyNGN">₦1,234.56</label>
								</div>
								<div class="control-group-inside">
									<label class="label" for="ccyTHB">
										<input type="radio" name="ccy_grp" id="ccyTHB">฿1,234.56</label>
								</div>
							</div>
							<!-- when odd number of currencies, fill right column -->
							<!-- <label class="label">&nbsp;</label> -->

							<hr>

							<div class="control-group">
								<label class="label" for="MMDDYY">
									<input type="radio" name="date_grp" id="MMDDYY">mm/dd/yyyy</label>
							</div>
							<div class="control-group">
								<label class="label" for="DDMMYY">
									<input type="radio" name="date_grp" id="DDMMYY">dd/mm/yyyy</label>
							</div>
							<div class="control-group">
								<label class="label" for="YYMMDD">
									<input type="radio" name="date_grp" id="YYMMDD">yyyy-mm-dd</label>
							</div>

						</form>
					</div>
					<p class="text-center">All calculators will remember your choice. You may also
						change it at any
						time.
					</p>
					<p class="text-center">Clicking
						<b>&quot;Save changes&quot;</b> will cause the calculator to reload. Your
						edits will be
						lost.
					</p>
				</div>
				<div class="modal-footer">
					<button id="CURRENCYDATE_cancel" type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<button id="CURRENCYDATE_save" type="button" class="btn btn-primary" data-dismiss="modal">Save changes</button>
				</div>
			</div>
		</div>
	</div>
	<!--CURRENCYDATE modal-->
	<!-- end currency date options -->

</div>
<!--id="fc-modals"-->
<!-- end dialog code -->


<?php
}
?>
<!--end auto loan calculator plugin-->