<?php
/** Internal implementation for the AC Auto Loan Calculator. */

/** Preserve the legacy whole-record repair and stored option order. */
function fc_autoloan_repair_legacy_options($options)
{
	if (!array_key_exists('op_size', $options) || !array_key_exists('op_custom_style', $options) || !array_key_exists('op_add_link', $options) || !array_key_exists('op_brand_name', $options) || !array_key_exists('op_hide_resize', $options) || !array_key_exists('op_price', $options) || !array_key_exists('op_dwn_pmt', $options) || !array_key_exists('op_loan_amt', $options) || !array_key_exists('op_n_months', $options) || !array_key_exists('op_rate', $options) || !array_key_exists('op_currency', $options) || !array_key_exists('op_date_mask', $options)) {
		update_option('acautoloan_key', fc_autoloan_get_activation_defaults());
		$options = get_option('acautoloan_key'); // keep everything in sync
	}

	return $options;
}

function fc_autoloan_parse_admin_submission($post, $newoptions)
{
	$newoptions['op_size'] = strip_tags(stripslashes($post['acautoloan-op_size']));
	if (strtolower($newoptions['op_size']) != 'tiny' && strtolower($newoptions['op_size']) != 'small' && strtolower($newoptions['op_size']) != 'medium') {
		$newoptions['op_size'] = 'large';
	}
	$newoptions['op_custom_style'] = strip_tags(stripslashes($post['acautoloan-op_custom_style']));
	if (strtolower($newoptions['op_custom_style']) != 'yes') {
		$newoptions['op_custom_style'] = 'No';
	}
	$newoptions['op_add_link'] = strip_tags(stripslashes($post['acautoloan-op_add_link']));
	if (strtolower($newoptions['op_add_link']) != 'yes') {
		$newoptions['op_add_link'] = 'no';
	}
	// allow word characters, numbers, ampersand, dash, apostrophe, space and number sign
	$newoptions['op_brand_name'] = preg_replace("/[^\w#&'\-,. ]/", '', $post['acautoloan-op_brand_name']);
	if (strtolower($newoptions['op_add_link']) != 'yes') {
		$newoptions['op_brand_name'] = '';
	}
	$newoptions['op_hide_resize'] = strip_tags(stripslashes($post['acautoloan-op_hide_resize']));
	if (strtolower($newoptions['op_hide_resize']) != 'yes') {
		$newoptions['op_hide_resize'] = 'no';
	}
	foreach (array(
		'op_price',
		'op_dwn_pmt',
		'op_loan_amt',
		'op_n_months',
		'op_rate',
		'op_currency',
		'op_date_mask',
		'op_theme_base_font_size',
		'op_theme_primary_color',
		'op_theme_primary_color_hover',
		'op_theme_primary_color_light',
		'op_theme_primary_color_text',
		'op_theme_primary_color_text_inverse',
		'op_theme_background_muted',
		'op_theme_background_color_disabled',
		'op_theme_background_calculator_color',
		'op_theme_background_modal_color',
		'op_theme_border_color',
		'op_theme_text_color',
		'op_theme_tooltip_text_color',
		'op_theme_shadow_color',
		'op_theme_primary_font_family_stack',
		'op_theme_mono_font_family_stack',
		'op_calculator_min_width_tiny',
		'op_calculator_max_width_tiny',
		'op_calculator_min_width_small',
		'op_calculator_max_width_small',
		'op_calculator_min_width_medium',
		'op_calculator_max_width_medium',
		'op_calculator_min_width_large',
		'op_calculator_max_width_large',
		'op_hide_intl_conventions',
		'op_hide_payment_method',
	) as $key) {
		$newoptions[$key] = strip_tags(stripslashes($post['acautoloan-' . $key]));
	}
	return $newoptions;
}

function fc_autoloan_validate_admin_numbers($newoptions, $options)
{
	$error_messages = array();

	// start additional validation - validate what user entered via the admin's GUI page.
	if (!is_numeric($newoptions['op_price'])) {
		$newoptions['op_price'] = $options['op_price']; // leave it unchanged
		$error_messages[] = __('Please enter a valid number for "Default price".', 'fc-auto-loan-calculator') . "<br>";
	}
	if (!is_numeric($newoptions['op_dwn_pmt'])) {
		$newoptions['op_dwn_pmt'] = $options['op_dwn_pmt']; // leave it unchanged
		$error_messages[] = __('Please enter a valid number for "Default down payment".', 'fc-auto-loan-calculator') . "<br>";
	}
	if (!is_numeric($newoptions['op_loan_amt'])) {
		$newoptions['op_loan_amt'] = $options['op_loan_amt']; // leave it unchanged
		$error_messages[] = __('Please enter a valid number for "Default loan amount."', 'fc-auto-loan-calculator') . "<br>";
	}
	if (!is_numeric($newoptions['op_n_months'])) {
		$newoptions['op_n_months'] = $options['op_n_months'];
		$error_messages[] = __('Please enter a valid number for "Default number of months."', 'fc-auto-loan-calculator') . "<br>";
	}
	if (!is_numeric($newoptions['op_rate'])) {
		$newoptions['op_rate'] = $options['op_rate'];
		$error_messages[] = __('Please enter a valid number for "Default interest rate."', 'fc-auto-loan-calculator') . "<br>";
	}
	// [KT] 02/05/2020 - new options
	if (!is_numeric($newoptions['op_currency'])) {
		$newoptions['op_currency'] = '999';
		$error_messages[] = __('Please enter a valid value for "Default Currency."', 'fc-auto-loan-calculator') . "<br>";
	}
	if (!is_numeric($newoptions['op_date_mask'])) {
		$newoptions['op_date_mask'] = '999';
		$error_messages[] = __('Please enter a valid number for "Default Date Format."', 'fc-auto-loan-calculator') . "<br>";
	}

	return array($newoptions, $error_messages);
}

function fc_autoloan_validate_admin_styles($newoptions, $options)
{
	$error_messages = array();

	// Validation for CSS dimension values (e.g., min/max width with units like px, rem)
	foreach (
		[
			'op_calculator_min_width_tiny',
			'op_calculator_max_width_tiny',
			'op_calculator_min_width_small',
			'op_calculator_max_width_small',
			'op_calculator_min_width_medium',
			'op_calculator_max_width_medium',
			'op_calculator_min_width_large',
			'op_calculator_max_width_large',
			'op_theme_base_font_size'
		] as $option
	) {
		if (!preg_match('/^\d+(px|rem|em|%)$/', $newoptions[$option])) {
			// Leave the value unchanged if validation fails
			$newoptions[$option] = $options[$option];
			$error_messages[] = __(sprintf('Please enter a valid CSS dimension (e.g., "340px", "10rem") for "%s".', $option), 'fc-auto-loan-calculator');
		}
	}

	// Validation for color values (e.g., hex color, rgba, or rgb)
	foreach (
		[
			'op_theme_primary_color',
			'op_theme_primary_color_hover',
			'op_theme_primary_color_light',
			'op_theme_primary_color_text',
			'op_theme_primary_color_text_inverse',
			'op_theme_background_muted',
			'op_theme_background_color_disabled',
			'op_theme_background_calculator_color',
			'op_theme_background_modal_color',
			'op_theme_border_color',
			'op_theme_text_color',
			'op_theme_tooltip_text_color',
			'op_theme_shadow_color'
		] as $option
	) {

		if (!preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$|^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*(,\s*0?\.\d+)?\s*\)$/', $newoptions[$option])) {
			// Leave the value unchanged if validation fails
			$newoptions[$option] = $options[$option];
			$error_messages[] = __(sprintf('Please enter a valid color value (e.g., "#ffffff", "rgba(255, 255, 255, 0.5)") for "%s".', $option), 'fc-auto-loan-calculator');
		}
	}

	return array($newoptions, $error_messages);
}

function fc_autoloan_validate_admin_options($candidate, $previous)
{
	list($candidate, $numeric_errors) = fc_autoloan_validate_admin_numbers($candidate, $previous);
	list($candidate, $style_errors) = fc_autoloan_validate_admin_styles($candidate, $previous);
	return array($candidate, array_merge($numeric_errors, $style_errors));
}

function fc_autoloan_can_save_admin_options($post)
{
	return wp_verify_nonce($post['acautoloan_opts'], 'fc_options')
	&& is_user_logged_in() && current_user_can('update_plugins');
}

function fc_autoloan_save_admin_options($options)
{
	update_option('acautoloan_key', $options);
}

function fc_autoloan_show_admin_options()
{
	$options = fc_autoloan_repair_legacy_options(get_option('acautoloan_key'));
	$newoptions = $options;
	if (!empty($_POST['acautoloan_opts'])) {
		$candidate = fc_autoloan_parse_admin_submission($_POST, $options);
		list($newoptions, $errors) = fc_autoloan_validate_admin_options($candidate, $options);
		if (!empty($errors)) {
			error_log('AC Auto Loan Calculator Plugin admin page error -> ' . implode(', ', $errors));
		}
	}
	if ($options != $newoptions && fc_autoloan_can_save_admin_options($_POST)) {
		$options = $newoptions;
		fc_autoloan_save_admin_options($options);
	}
	fc_autoloan_render_admin_options($options);
}

function fc_autoloan_render_admin_options($options)
{
	$brand_name = esc_attr($options['op_brand_name']);
	$price = esc_attr($options['op_price']);
	$dwn_pmt = esc_attr($options['op_dwn_pmt']);
	$loan_amt = esc_attr($options['op_loan_amt']);
	$n_months = esc_attr($options['op_n_months']);
	$rate = esc_attr($options['op_rate']);
	// [KT] 02/05/2020
	$currency = esc_attr($options['op_currency']);
	$date_mask = esc_attr($options['op_date_mask']);

	include FC_AUTOLOAN_PLUGIN_DIR . 'en/templates/admin-options.php';
}
