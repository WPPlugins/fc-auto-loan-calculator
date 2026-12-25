<?php include __DIR__ . '/templates/conventions.php'; ?><?php

// see CSS vars for min-width and max-width for each calculator size.

// rather than using exclusively a CSS solution for setting size, PHP is used as well
// so that the text displayed can vary
include __DIR__ . '/templates/calculator-' . (in_array(strtolower($size), array('tiny', 'small', 'medium')) ? strtolower($size) : 'large') . '.php';
?>

<!-- below included with all calculator layouts -->

<!-- start dialog code -->
<!-- 5 modals-->
<!-- currency-date (CURRENCYDATE), report (RPT), charts (CHART), help (HLP), and message (MSG) -->

<?php include __DIR__ . '/templates/modals.php'; ?>