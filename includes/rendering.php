<?php
/** Internal implementation for the AC Auto Loan Calculator. */

function fc_autoloan_build_view_model($config)
{
	$view = array_intersect_key($config, array_flip(array(
		'size', 'brand_name', 'add_link', 'hide_resize', 'hide_intl_conventions',
		'hide_payment_method', 'price', 'dwn_pmt', 'loan_amt', 'n_months',
		'rate', 'currency', 'date_mask'
	)));
	$label = __('Auto Loan Calculator', 'fc-auto-loan-calculator');
	$view['title'] = $config['brand_name'] != '' && strtolower($config['add_link']) == 'yes'
		? $config['brand_name'] . '<br>' . $label : $label;
	return $view;
}

/** Returns markup and claims shared fragments in their original render order.
 * Uses the existing page-wide globals so other calculator types share dialogs.
 */
function fc_autoloan_render_calculator($view)
{
	$title = $view['title'];
	$size = $view['size'];
	$brand_name = $view['brand_name'];
	$add_link = $view['add_link'];
	$hide_resize = $view['hide_resize'];
	$hide_intl_conventions = $view['hide_intl_conventions'];
	$hide_payment_method = $view['hide_payment_method'];
	$price = $view['price'];
	$dwn_pmt = $view['dwn_pmt'];
	$loan_amt = $view['loan_amt'];
	$n_months = $view['n_months'];
	$rate = $view['rate'];
	$currency = $view['currency'];
	$date_mask = $view['date_mask'];
	ob_start();
	try {
		include FC_AUTOLOAN_PLUGIN_DIR . 'en/calculator.gui.php';
		return ob_get_contents();
	} finally {
		ob_end_clean();
	}
}

function fc_autoloan_claim_conventions()
{
	global $ac_rendered_conventions;
	if ($ac_rendered_conventions !== false) {
		return false;
	}
	$ac_rendered_conventions = true;
	return true;
}

function fc_autoloan_claim_modal($id)
{
	global $ac_rendered_modals;
	if (in_array($id, $ac_rendered_modals)) {
		return false;
	}
	$ac_rendered_modals[] = $id;
	return true;
}
