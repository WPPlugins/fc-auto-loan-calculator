<?php
/** Internal implementation for the AC Auto Loan Calculator. */

function fc_autoloan_is_shortcode($options, $code)
{
	return !empty($code) || (!empty($options) && array_key_exists(0, $options) && in_array(strtolower($options[0]), array('fcloanplugin', 'fcautoloanplugin')));
}

/** Resolve aliases before sources; isset deliberately treats null as absent.
* Numeric validators emit legacy diagnostics here, before GUI buffering.
*/
function fc_autoloan_resolve_legacy_options($options, $shortcode)
{
	$sources = $shortcode
	? array(shortcode_atts(fc_autoloan_get_shortcode_defaults(), $options))
	: array($options, get_option('acautoloan_key'));
	$processed = array();
	foreach (fc_autoloan_get_option_definitions() as $name => $definition) {
		$processed[$name] = fc_autoloan_get_processed_option($name, $definition['keys'], $sources, $definition['default'], $definition['validate']);
	}
	return fc_autoloan_apply_display_rules($processed);
}

function fc_autoloan_apply_display_rules($config)
{
	if ($config['add_link'] !== 'Yes') {
		$config['brand_name'] = '';
	}
	return $config;
}
