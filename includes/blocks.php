<?php
/** Native block integration. Legacy rendering remains independent of this module. */

function fc_autoloan_blocks_available()
{
	global $wp_version;
	return isset($wp_version) && version_compare($wp_version, '6.3', '>=') && function_exists('register_block_type');
}

/** Schema defaults come from the same context as [fcautoloanplugin]. */
function fc_autoloan_block_attributes()
{
	$attributes = array();
	$shortcode = fc_autoloan_get_shortcode_defaults();
	foreach (fc_autoloan_get_option_definitions() as $name => $definition) {
		$value = $shortcode['sc_' . $name];
		$attributes[$name] = array('type' => 'string', 'default' => (string) ($value === null ? $definition['default'] : $value));
	}
	return $attributes;
}

function fc_autoloan_register_block()
{
	if (!fc_autoloan_blocks_available()) {
		return;
	}
	$asset = require FC_AUTOLOAN_PLUGIN_DIR . 'admin/blocks/index.asset.php';
	wp_register_script('fc-autoloan-block-editor', plugins_url('admin/blocks/index.js', FC_AUTOLOAN_PLUGIN_FILE), $asset['dependencies'], $asset['version'], true);
	wp_register_style('fc-autoloan-block-editor-style', plugins_url('admin/blocks/editor.css', FC_AUTOLOAN_PLUGIN_FILE), array(), $asset['version']);
	register_block_type(FC_AUTOLOAN_PLUGIN_DIR . 'admin/blocks', array(
		'attributes' => fc_autoloan_block_attributes(),
		'render_callback' => 'fc_autoloan_render_block',
	));
}

/** Extra CSS checks apply only to new block input, never to legacy settings. */
function fc_autoloan_block_css_is_safe($value, $validator)
{
	if (preg_match('/[;{}<>\\\\\x00-\x1f]|\/\*|\*\/|url\s*\(|@/i', $value)) {
		return false;
	}
	if ($validator === 'fc_autoloan_validate_font_stack') {
		return (bool) preg_match('/^[\p{L}\p{N}\s,\x27"_-]+$/u', $value);
	}
	if ($validator === 'fc_autoloan_validate_shadow') {
		return (bool) preg_match('/^(none|[\d\s.,()%#a-z-]+)$/i', $value);
	}
	return true;
}

/** Return config and diagnostics; validators must not echo outside the block. */
function fc_autoloan_normalize_block($attributes)
{
	$input = array();
	$attributes = is_array($attributes) ? $attributes : array();
	foreach (fc_autoloan_get_option_definitions() as $name => $definition) {
		if (!isset($attributes[$name]) || !is_string($attributes[$name])) {
			continue;
		}
		$value = $attributes[$name];
		if ($definition['css'] !== null && !fc_autoloan_block_css_is_safe($value, $definition['validate'])) {
			$value = $definition['default'];
		}
		$input['sc_' . $name] = $value;
	}
	ob_start();
	try {
		$config = fc_autoloan_resolve_legacy_options($input, true);
		$diagnostics = ob_get_contents();
	} finally {
		ob_end_clean();
	}
	return array($config, $diagnostics);
}

function fc_autoloan_render_block($attributes)
{
	list($config, $diagnostics) = fc_autoloan_normalize_block($attributes);
	$style_done = wp_style_is('accuratecalcs-style', 'done');
	fc_autoloan_register_frontend_assets();
	fc_autoloan_enqueue_calculator_scripts();
	fc_autoloan_enqueue_calculator_styles($config);
	// A block may first render after wp_head in a classic theme or widget area.
	// Print only still-pending styles; WordPress's done list prevents duplicates.
	$styles = '';
	if (did_action('wp_head')) {
		ob_start();
		wp_print_styles(array('accuratecalcs-style', 'accuratecalcs-custom-style'));
		$styles = ob_get_clean();
	}
	if ($style_done) {
		$css = fc_autoloan_build_theme_css($config);
		if ($css !== ':root {}') {
			$styles .= '<style>' . $css . '</style>';
		}
	}
	// do_blocks runs before wptexturize; shortcodes run after it. A narrowly
	// excluded custom element preserves the legacy text without disabling the
	// theme's typography processing for other content. It creates no layout box.
	return $styles . '<div ' . get_block_wrapper_attributes() . '><fc-autoloan-output style="display:contents">' . $diagnostics . fc_autoloan_render_calculator(fc_autoloan_build_view_model($config)) . '</fc-autoloan-output></div>';
}

function fc_autoloan_block_no_texturize_tags($tags)
{
	$tags[] = 'fc-autoloan-output';
	return $tags;
}

/** Remove the guard after the first content pass, where do_shortcode also runs.
 * A block theme may later texturize the complete template, including legacy
 * shortcode output. Leaving the guard in that outer pass would differ again.
 */
function fc_autoloan_unwrap_block_typography_guard($content)
{
	if (strpos($content, '<fc-autoloan-output style="display:contents">') === false) {
		return $content;
	}
	return str_replace(array('<fc-autoloan-output style="display:contents">', '</fc-autoloan-output>'), '', $content);
}

function fc_autoloan_preview_permission()
{
	return current_user_can('edit_posts') || current_user_can('edit_theme_options');
}

/** Template-only preview: no assets enqueued and no shared fragment claims. */
function fc_autoloan_preview_document($attributes)
{
	list($config, $diagnostics) = fc_autoloan_normalize_block($attributes);
	$view = fc_autoloan_build_view_model($config);
	// These names are the established template interface, not arbitrary input.
	extract($view, EXTR_SKIP);
	ob_start();
	try {
		include FC_AUTOLOAN_PLUGIN_DIR . 'en/templates/calculator-' . $size . '.php';
		$calculator = ob_get_contents();
	} finally {
		ob_end_clean();
	}
	$links = '';
	$files = array(FC_AUTOLOAN_CSS_SCOPED_RESET, FC_AUTOLOAN_CSS_MAIN);
	if ($config['custom_style'] === 'Yes') {
		$files[] = FC_AUTOLOAN_CSS_CUSTOM;
	}
	foreach ($files as $file) {
		$links .= '<link rel="stylesheet" href="' . esc_url(plugins_url($file, FC_AUTOLOAN_PLUGIN_FILE)) . '?ver=' . rawurlencode(FC_AUTOLOAN_VER) . '">';
	}
	return '<!doctype html><html ' . get_language_attributes() . '><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
		. '<meta name="fc-autoloan-currency" content="' . esc_attr($config['currency']) . '"><meta name="fc-autoloan-date-mask" content="' . esc_attr($config['date_mask']) . '">' . $links
		. '<style>' . fc_autoloan_build_theme_css($config) . 'body{margin:0;padding:0;display:flow-root}</style></head><body inert>'
		. $diagnostics . $calculator . '</body></html>';
}

function fc_autoloan_register_preview_route()
{
	if (!fc_autoloan_blocks_available()) {
		return;
	}
	register_rest_route('fc-auto-loan/v1', '/preview', array(
		'methods' => 'POST',
		'permission_callback' => 'fc_autoloan_preview_permission',
		'callback' => function ($request) {
			return rest_ensure_response(array('html' => fc_autoloan_preview_document($request->get_param('attributes'))));
		},
		'args' => array('attributes' => array('type' => 'object', 'required' => true)),
	));
}

/** Read currency options from the current PHP conventions template. */
function fc_autoloan_block_currency_options()
{
	$source = file_get_contents(FC_AUTOLOAN_PLUGIN_DIR . 'en/templates/admin-options.php');
	preg_match_all('/<option value="(\d+)"[^\n]*?<\?php echo \(\x27([^\n]*?)\x27\); \?>/', $source, $matches, PREG_SET_ORDER);
	$options = array();
	foreach ($matches as $match) {
		$options[] = array('value' => $match[1], 'label' => html_entity_decode(str_replace('&nbsp;', ' ', $match[2]), ENT_QUOTES, 'UTF-8'));
	}
	return $options;
}

function fc_autoloan_enqueue_block_editor()
{
	if (!fc_autoloan_blocks_available()) {
		return;
	}
	$attributes = fc_autoloan_block_attributes();
	$defaults = array();
	foreach ($attributes as $name => $schema) {
		$defaults[$name] = $schema['default'];
	}
	wp_add_inline_script('fc-autoloan-block-editor', 'window.fcAutoLoanBlock = ' . wp_json_encode(array(
		'attributes' => $attributes,
		'defaults' => $defaults,
		'currencies' => fc_autoloan_block_currency_options(),
	)) . ';', 'before');
	wp_set_script_translations('fc-autoloan-block-editor', 'fc-auto-loan-calculator', FC_AUTOLOAN_PLUGIN_DIR . 'languages');
}

add_action('init', 'fc_autoloan_register_block', 20);
add_action('rest_api_init', 'fc_autoloan_register_preview_route');
add_action('enqueue_block_editor_assets', 'fc_autoloan_enqueue_block_editor');
add_filter('no_texturize_tags', 'fc_autoloan_block_no_texturize_tags');
add_filter('the_content', 'fc_autoloan_unwrap_block_typography_guard', 10);
