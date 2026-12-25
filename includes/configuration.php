<?php
/** Internal implementation for the AC Auto Loan Calculator. */

/** Ordered definitions. Context defaults inherit default unless explicitly overridden.
 * An explicit null remains distinct from an omitted context override.
 */
function fc_autoloan_get_option_definitions()
{
	return array(
		'size' => array(
			'default' => 'large',
			'shortcode_default' => null,
			'activation_default' => null,
			'keys' => array('sc_size', 'op_size'),
			'validate' => 'fc_autoloan_validate_size',
			'css' => null,
		),
		'custom_style' => array(
			'default' => 'No',
			'keys' => array('sc_custom_style', 'op_custom_style'),
			'validate' => 'fc_autoloan_validate_yes_no',
			'css' => null,
		),
		'add_link' => array(
			'default' => 'No',
			'keys' => array('sc_add_link', 'op_add_link'),
			'validate' => 'fc_autoloan_validate_yes_no',
			'css' => null,
		),
		'brand_name' => array(
			'default' => '',
			'keys' => array('sc_brand_name', 'op_brand_name'),
			'validate' => 'fc_autoloan_validate_text',
			'css' => null,
		),
		'hide_resize' => array(
			'default' => 'No',
			'keys' => array('sc_hide_resize', 'op_hide_resize'),
			'validate' => 'fc_autoloan_validate_yes_no',
			'css' => null,
		),
		'hide_intl_conventions' => array(
			'default' => 'No',
			'keys' => array('sc_hide_intl_conventions', 'op_hide_intl_conventions'),
			'validate' => 'fc_autoloan_validate_yes_no',
			'css' => null,
		),
		'hide_payment_method' => array(
			'default' => 'No',
			'keys' => array('sc_hide_payment_method', 'op_hide_payment_method'),
			'validate' => 'fc_autoloan_validate_yes_no',
			'css' => null,
		),
		'price' => array(
			'default' => '35000.0',
			'keys' => array('sc_price', 'op_price'),
			'validate' => 'fc_autoloan_validate_loan_numeric',
			'css' => null,
		),
		'dwn_pmt' => array(
			'default' => '2000.0',
			'keys' => array('sc_dwn_pmt', 'op_dwn_pmt'),
			'validate' => 'fc_autoloan_validate_loan_numeric',
			'css' => null,
		),
		'loan_amt' => array(
			'default' => '0.0',
			'keys' => array('sc_loan_amt', 'op_loan_amt'),
			'validate' => 'fc_autoloan_validate_loan_numeric',
			'css' => null,
		),
		'n_months' => array(
			'default' => '48',
			'activation_default' => "60",
			'keys' => array('sc_n_months', 'op_n_months'),
			'validate' => 'fc_autoloan_validate_loan_numeric',
			'css' => null,
		),
		'rate' => array(
			'default' => '5.5',
			'keys' => array('sc_rate', 'op_rate'),
			'validate' => 'fc_autoloan_validate_loan_numeric',
			'css' => null,
		),
		'currency' => array(
			'default' => '999',
			'shortcode_default' => null,
			'keys' => array('sc_currency', 'op_currency'),
			'validate' => 'fc_autoloan_validate_digits',
			'css' => null,
		),
		'date_mask' => array(
			'default' => '999',
			'shortcode_default' => null,
			'keys' => array('sc_date_mask', 'op_date_mask'),
			'validate' => 'fc_autoloan_validate_digits',
			'css' => null,
		),
		'theme_base_font_size' => array(
			'default' => '16px',
			'keys' => array('sc_theme_base_font_size', 'op_theme_base_font_size'),
			'validate' => 'fc_autoloan_validate_dimension',
			'css' => '--ac-theme-base-font-size',
		),
		'theme_primary_color' => array(
			'default' => '#28a745',
			'keys' => array('sc_theme_primary_color', 'op_theme_primary_color'),
			'validate' => 'fc_autoloan_validate_color',
			'css' => '--ac-theme-primary-color',
		),
		'theme_primary_color_hover' => array(
			'default' => '#218838',
			'keys' => array('sc_theme_primary_color_hover', 'op_theme_primary_color_hover'),
			'validate' => 'fc_autoloan_validate_color',
			'css' => '--ac-theme-primary-color-hover',
		),
		'theme_primary_color_light' => array(
			'default' => '#30c853',
			'keys' => array('sc_theme_primary_color_light', 'op_theme_primary_color_light'),
			'validate' => 'fc_autoloan_validate_color',
			'css' => '--ac-theme-primary-color-light',
		),
		'theme_primary_color_text' => array(
			'default' => '#fff',
			'keys' => array('sc_theme_primary_color_text', 'op_theme_primary_color_text'),
			'validate' => 'fc_autoloan_validate_color',
			'css' => '--ac-theme-primary-color-text',
		),
		'theme_primary_color_text_inverse' => array(
			'default' => '#fff',
			'keys' => array('sc_theme_primary_color_text_inverse', 'op_theme_primary_color_text_inverse'),
			'validate' => 'fc_autoloan_validate_color',
			'css' => '--ac-theme-primary-color-text-inverse',
		),
		'theme_background_muted' => array(
			'default' => '#f7f7f7',
			'keys' => array('sc_theme_background_muted', 'op_theme_background_muted'),
			'validate' => 'fc_autoloan_validate_color',
			'css' => '--ac-theme-background-muted',
		),
		'theme_background_color_disabled' => array(
			'default' => '#efefef',
			'keys' => array('sc_theme_background_color_disabled', 'op_theme_background_color_disabled'),
			'validate' => 'fc_autoloan_validate_color',
			'css' => '--ac-theme-background-color-disabled',
		),
		'theme_background_calculator_color' => array(
			'default' => '#fff',
			'keys' => array('sc_theme_background_calculator_color', 'op_theme_background_calculator_color'),
			'validate' => 'fc_autoloan_validate_color',
			'css' => '--ac-theme-background-calculator-color',
		),
		'theme_background_modal_color' => array(
			'default' => '#fff',
			'keys' => array('sc_theme_background_modal_color', 'op_theme_background_modal_color'),
			'validate' => 'fc_autoloan_validate_color',
			'css' => '--ac-theme-background-modal-color',
		),
		'theme_border_color' => array(
			'default' => '#dee2e6',
			'keys' => array('sc_theme_border_color', 'op_theme_border_color'),
			'validate' => 'fc_autoloan_validate_color',
			'css' => '--ac-theme-border-color',
		),
		'theme_text_color' => array(
			'default' => '#333333',
			'keys' => array('sc_theme_text_color', 'op_theme_text_color'),
			'validate' => 'fc_autoloan_validate_color',
			'css' => '--ac-theme-text-color',
		),
		'theme_tooltip_text_color' => array(
			'default' => '#fff',
			'keys' => array('sc_theme_tooltip_text_color', 'op_theme_tooltip_text_color'),
			'validate' => 'fc_autoloan_validate_color',
			'css' => '--ac-theme-tooltip-text-color',
		),
		'theme_shadow_color' => array(
			'default' => 'rgba(0, 0, 0, 0.1)',
			'keys' => array('sc_theme_shadow_color', 'op_theme_shadow_color'),
			'validate' => 'fc_autoloan_validate_shadow',
			'css' => '--ac-theme-shadow-color',
		),
		'theme_primary_font_family_stack' => array(
			'default' => "Roboto, 'Helvetica Neue', Helvetica, Arial, sans-serif",
			'keys' => array('sc_theme_primary_font_family_stack', 'op_theme_primary_font_family_stack'),
			'validate' => 'fc_autoloan_validate_font_stack',
			'css' => '--ac-theme-primary-font-family-stack',
		),
		'theme_mono_font_family_stack' => array(
			'default' => "'Roboto Mono', 'Source Code Pro', ui-monospace, monospace",
			'keys' => array('sc_theme_mono_font_family_stack', 'op_theme_mono_font_family_stack'),
			'validate' => 'fc_autoloan_validate_font_stack',
			'css' => '--ac-theme-mono-font-family-stack',
		),
		'calculator_min_width_tiny' => array(
			'default' => '150px',
			'keys' => array('sc_calculator_min_width_tiny', 'op_calculator_min_width_tiny'),
			'validate' => 'fc_autoloan_validate_dimension',
			'css' => '--ac-calculator-min-width-tiny',
		),
		'calculator_max_width_tiny' => array(
			'default' => '250px',
			'keys' => array('sc_calculator_max_width_tiny', 'op_calculator_max_width_tiny'),
			'validate' => 'fc_autoloan_validate_dimension',
			'css' => '--ac-calculator-max-width-tiny',
		),
		'calculator_min_width_small' => array(
			'default' => '200px',
			'keys' => array('sc_calculator_min_width_small', 'op_calculator_min_width_small'),
			'validate' => 'fc_autoloan_validate_dimension',
			'css' => '--ac-calculator-min-width-small',
		),
		'calculator_max_width_small' => array(
			'default' => '300px',
			'keys' => array('sc_calculator_max_width_small', 'op_calculator_max_width_small'),
			'validate' => 'fc_autoloan_validate_dimension',
			'css' => '--ac-calculator-max-width-small',
		),
		'calculator_min_width_medium' => array(
			'default' => '200px',
			'keys' => array('sc_calculator_min_width_medium', 'op_calculator_min_width_medium'),
			'validate' => 'fc_autoloan_validate_dimension',
			'css' => '--ac-calculator-min-width-medium',
		),
		'calculator_max_width_medium' => array(
			'default' => '400px',
			'keys' => array('sc_calculator_max_width_medium', 'op_calculator_max_width_medium'),
			'validate' => 'fc_autoloan_validate_dimension',
			'css' => '--ac-calculator-max-width-medium',
		),
		'calculator_min_width_large' => array(
			'default' => '200px',
			'keys' => array('sc_calculator_min_width_large', 'op_calculator_min_width_large'),
			'validate' => 'fc_autoloan_validate_dimension',
			'css' => '--ac-calculator-min-width-large',
		),
		'calculator_max_width_large' => array(
			'default' => '440px',
			'keys' => array('sc_calculator_max_width_large', 'op_calculator_max_width_large'),
			'validate' => 'fc_autoloan_validate_dimension',
			'css' => '--ac-calculator-max-width-large',
		),
	);
}

function fc_autoloan_get_render_defaults()
{
	$defaults = array();
	foreach (fc_autoloan_get_option_definitions() as $name => $definition) {
		$defaults[$name] = $definition['default'];
	}
	return $defaults;
}

function fc_autoloan_get_shortcode_defaults()
{
	$definitions = fc_autoloan_get_option_definitions();
	$defaults = array();
	foreach (array(
		'size',
		'custom_style',
		'add_link',
		'brand_name',
		'hide_resize',
		'price',
		'dwn_pmt',
		'loan_amt',
		'n_months',
		'rate',
		'currency',
		'date_mask',
		'hide_intl_conventions',
		'hide_payment_method',
		'theme_base_font_size',
		'theme_primary_color',
		'theme_primary_color_hover',
		'theme_primary_color_light',
		'theme_primary_color_text',
		'theme_primary_color_text_inverse',
		'theme_background_muted',
		'theme_background_color_disabled',
		'theme_background_calculator_color',
		'theme_background_modal_color',
		'theme_border_color',
		'theme_text_color',
		'theme_tooltip_text_color',
		'theme_shadow_color',
		'theme_primary_font_family_stack',
		'theme_mono_font_family_stack',
		'calculator_min_width_tiny',
		'calculator_max_width_tiny',
		'calculator_min_width_small',
		'calculator_max_width_small',
		'calculator_min_width_medium',
		'calculator_max_width_medium',
		'calculator_min_width_large',
		'calculator_max_width_large',
	) as $name) {
		$definition = $definitions[$name];
		$defaults['sc_' . $name] = array_key_exists('shortcode_default', $definition)
			? $definition['shortcode_default'] : $definition['default'];
	}
	return $defaults;
}

function fc_autoloan_get_activation_defaults()
{
	$definitions = fc_autoloan_get_option_definitions();
	$defaults = array();
	foreach (array(
		'size',
		'custom_style',
		'add_link',
		'brand_name',
		'hide_resize',
		'price',
		'dwn_pmt',
		'loan_amt',
		'n_months',
		'rate',
		'currency',
		'date_mask',
		'theme_base_font_size',
		'theme_primary_color',
		'theme_primary_color_hover',
		'theme_primary_color_light',
		'theme_primary_color_text',
		'theme_primary_color_text_inverse',
		'theme_background_muted',
		'theme_background_color_disabled',
		'theme_background_calculator_color',
		'theme_background_modal_color',
		'theme_border_color',
		'theme_text_color',
		'theme_tooltip_text_color',
		'theme_shadow_color',
		'theme_primary_font_family_stack',
		'theme_mono_font_family_stack',
		'calculator_min_width_tiny',
		'calculator_max_width_tiny',
		'calculator_min_width_small',
		'calculator_max_width_small',
		'calculator_min_width_medium',
		'calculator_max_width_medium',
		'calculator_min_width_large',
		'calculator_max_width_large',
		'hide_intl_conventions',
		'hide_payment_method',
	) as $name) {
		$definition = $definitions[$name];
		$defaults['op_' . $name] = array_key_exists('activation_default', $definition)
			? $definition['activation_default'] : $definition['default'];
	}
	$defaults['op_preparer'] = null;
	$defaults['op_preparer_company'] = null;
	$defaults['op_preparer_address'] = null;
	$defaults['op_preparer_city_state'] = null;
	$defaults['op_preparer_phone'] = null;
	$defaults['op_preparer_email'] = null;
	return $defaults;
}
