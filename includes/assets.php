<?php
/** Internal implementation for the AC Auto Loan Calculator. */

/** Legacy hook callback; asset registration is reusable independently. */
function fc_autoloan_enqueue_scripts()
{
	fc_autoloan_register_frontend_assets();
}

function fc_autoloan_register_frontend_assets()
{
	// Register the hack script required for i18n support for ES6 modules.
	wp_register_script('fc-i18n-auto-loan', plugin_dir_url(FC_AUTOLOAN_PLUGIN_FILE) . 'dist/js/ac-i18n-fix.js', array('wp-i18n'), null, true);

	// Register the module script
	wp_register_script('fc-auto-loan-interface', plugins_url(FC_AUTOLOAN_JS_ENTRY, FC_AUTOLOAN_PLUGIN_FILE), array(), FC_AUTOLOAN_VER, true);


}

function fc_autoloan_add_module_to_js($tag, $handle, $src)
{
	// Check if this is the handle for the script that needs the module type
	if ('fc-auto-loan-interface' === $handle) {
		// Add the type="module" attribute
		$tag = '<script type="module" src="' . esc_url($src) . '"></script>';
	}
	return $tag;
}

/**
* Enqueue backend stylesheet for Appearance -> Widget page
*/
function fc_autoloan_admin_styles($hook)
{
	// Check if we're on the plugin's settings page.
	if ($hook != 'widgets.php') {
		return;
	}

	// Enqueue the custom stylesheet
	wp_enqueue_style('ac-plugin-admin-style', plugin_dir_url(FC_AUTOLOAN_PLUGIN_FILE) . 'dist/css/admin-styles.css');
}

function fc_autoloan_enqueue_calculator_scripts()
{
	wp_enqueue_script('fc-i18n-auto-loan');
	wp_enqueue_script('fc-auto-loan-interface');
	wp_set_script_translations('fc-i18n-auto-loan', 'fc-auto-loan-calculator', plugin_dir_path(FC_AUTOLOAN_PLUGIN_FILE) . 'languages');
}
function fc_autoloan_enqueue_calculator_styles($config)
{
	$custom_style = $config['custom_style'];
	// REGISTER STYLES

	// Register the scoped reset styles first
	wp_register_style('accuratecalcs-reset-style', plugins_url(FC_AUTOLOAN_CSS_SCOPED_RESET, FC_AUTOLOAN_PLUGIN_FILE), array(), FC_AUTOLOAN_VER, 'screen');

	// Register the main styles with 'accuratecalcs-reset-style' as a dependency
	wp_register_style('accuratecalcs-style', plugins_url(FC_AUTOLOAN_CSS_MAIN, FC_AUTOLOAN_PLUGIN_FILE), array('accuratecalcs-reset-style'), FC_AUTOLOAN_VER, 'screen');

	// Always enqueue the main styles
	wp_enqueue_style('accuratecalcs-style');

	// Optionally register and enqueue the custom styles last, so they can override the others
	if (strtolower($custom_style) === 'yes') {
		wp_register_style('accuratecalcs-custom-style', plugins_url(FC_AUTOLOAN_CSS_CUSTOM, FC_AUTOLOAN_PLUGIN_FILE), array('accuratecalcs-reset-style'), FC_AUTOLOAN_VER, 'screen');
		wp_enqueue_style('accuratecalcs-custom-style');
	}

	$custom_css = fc_autoloan_build_theme_css($config);
	if (trim($custom_css) !== ':root {}') {
		wp_add_inline_style('accuratecalcs-style', $custom_css);
	}
	if (strtolower($custom_style) === 'yes') {
		wp_enqueue_style('accuratecalcs-custom-style');
	}
}
