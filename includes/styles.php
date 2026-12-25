<?php
/** Internal implementation for the AC Auto Loan Calculator. */

/** Retain global scope, declaration order, escaping, and default omissions. */
function fc_autoloan_build_theme_css($config)
{
	$css = ':root {';
	foreach (fc_autoloan_get_option_definitions() as $name => $definition) {
		if ($definition['css'] !== null && !empty($config[$name]) && $config[$name] !== $definition['default']) {
			$css .= $definition['css'] . ': ' . esc_attr($config[$name]) . ';';
		}
	}
	return $css . '}';
}
