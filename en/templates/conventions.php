<!-- eslint-disable @html-eslint/no-duplicate-id -->

<!--pass website's default currency selection and / or date mask for JavaScript access-->
<?php
// prevent duplicates from being loaded
global $ac_rendered_conventions; // Bring the global variable into scope

// Check if conventions ID has already been rendered
if (fc_autoloan_claim_conventions()) {
?>
	<div id="ac-conventions" class="ac-conventions" style="position:absolute; left:-9999px; top:-9999px">
		<input type="text" id="ac-currency" value="<?php echo $currency ?>">
		<input type="text" id="ac-date_mask" value="<?php echo $date_mask ?>">
	</div>
<?php
}
?>

