<?php

/**
 * AccurateCalculators.com auto loan calculator plugin
 *
 * Copyright (c) 2025 AccurateCalculators.com
 * https://AccurateCalculators.com
 *
 * This is an add-on for WordPress
 * http://wordpress.org/
 *
 * This program is free software; you can redistribute it and/or
 * modify it under the terms of the GNU General Public License
 * as published by the Free Software Foundation; either version 2
 * of the License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * The copyright and this notice must remain intact with any derivations
 * of this plugin.
 */

/**
 * Plugin Name: AC Auto Loan Calculator
 * Plugin URI: https://AccurateCalculators.com/calculator-plugins/auto-loan-plugin
 * Description: A responsive auto loan calculator with down payment support, payment schedules, and interactive charts. Rebrand with your name. Supports 90 currencies, 6 date formats, and 15 languages. Highly customizable via extensive configuration options. Native Blocks are optional; existing shortcode, template, and sidebar placements remain supported.
 * Version: 3.0
 * Author: AccurateCalculators.com
 * Author URI: https://AccurateCalculators.com
 * License: GPL2
 * Text Domain: fc-auto-loan-calculator
 * Domain Path: /languages
 */

// [KT] 02/05/2020 - added options for website owner to set default currency and date mask
// [KT] 09/19/2021 - added support for .PO translation files, requires WordPress 5.0 or greater
// [KT] 03/28/2023 - updated to reflect change in support domain from financial-calculators.com to AccurateCalculators.com

/*
	Prefixes:
	ac or ac_ : accurate calculators
	op_ : option, set via plugin's admin panel or passed in options object
	sc_ : a shortcode parameter

	Option array:
	array('op_size' => "large",
		'op_custom_style' => "No",
		'op_add_link' => "No",
		'op_brand_name' => "",
		'op_hide_resize' => "No",
		'op_price' => "35000.0",
		'op_dwn_pmt' => "2000.0",
		'op_loan_amt' => "0.0",
		'op_n_months' => "48",
		'op_rate' => "5.5"
		[KT] 02/05/2020 - new options below
		'op_currency' => "0",
		'op_date_mask' => "0",
		[KT] 08/21/2024 - new options
		'op_theme_base_font_size' => "16px",
		'op_theme_primary_color' => "#28a745",
		'op_theme_primary_color_hover' => "#218838",
		'op_theme_primary_color_light' => "#30c853",
		'op_theme_primary_color_text' => "#fff",
		'op_theme_primary_color_text_inverse' => "#fff",
		'op_theme_background_muted' => "#f7f7f7",
		'op_theme_background_color_disabled' => "#efefef",
		'op_theme_background_calculator_color' => "#fff",
		'op_theme_background_modal_color' => "#fff",
		'op_theme_border_color' => "#dee2e6",
		'op_theme_text_color' => "#333333",
		'op_theme_tooltip_text_color' => "#fff",
		'op_theme_shadow_color' => "rgba(0, 0, 0, 0.1)",
		'op_theme_primary_font_family_stack' => "Roboto, 'Helvetica Neue', Helvetica, Arial, sans-serif",
		'op_theme_mono_font_family_stack' => "'Roboto Mono', 'Source Code Pro', ui-monospace, monospace",
		'op_calculator_min_width_tiny' => "150px",
		'op_calculator_max_width_tiny' => "250px",
		'op_calculator_min_width_small' => "200px",
		'op_calculator_max_width_small' => "300px",
		'op_calculator_min_width_medium' => "200px",
		'op_calculator_max_width_medium' => "400px",
		'op_calculator_min_width_large' => "200px",
		'op_calculator_max_width_large' => "440px"
		'op_hide_intl_conventions' => "No",
		'op_hide_payment_method' => "No",
		)

	Shortcode - all options:
	[fcautoloanplugin sc_size="large" sc_custom_style="No" sc_add_link="No" sc_brand_name="" sc_hide_resize="No" sc_price="35000.0" sc_dwn_pmt="2000.0" sc_loan_amt="0.0" sc_n_months="48" sc_rate="5.5" sc_currency="0" sc_date_mask="0" sc_theme_base_font_size="16px" sc_theme_primary_color="#28a745" sc_theme_primary_color_hover="#218838" sc_theme_primary_color_light="#30c853" sc_theme_primary_color_text="#fff" sc_theme_primary_color_text_inverse="#fff" sc_theme_background_muted="#f7f7f7" sc_theme_background_color_disabled="#efefef" sc_theme_background_calculator_color="#fff" sc_theme_background_modal_color="#fff" sc_theme_border_color="#dee2e6" sc_theme_text_color="#333333" sc_theme_tooltip_text_color="#fff" sc_theme_shadow_color="rgba(0, 0, 0, 0.1)" sc_theme_primary_font_family_stack="Roboto, 'Helvetica Neue', Helvetica, Arial, sans-serif" sc_theme_mono_font_family_stack="'Roboto Mono', 'Source Code Pro', ui-monospace, monospace" sc_calculator_min_width_tiny="150px" sc_calculator_max_width_tiny="250px" sc_calculator_min_width_small="200px" sc_calculator_max_width_small="300px" sc_calculator_min_width_medium="200px" sc_calculator_max_width_medium="400px" sc_calculator_min_width_large="200px" sc_calculator_max_width_large="440px" sc_hide_intl_conventions="No" sc_hide_payment_method="No"]


	Function call:
	show_fcautoloan_plugin(<option array>);
*/




// Define constants for easy migration across plugins
const FC_AUTOLOAN_VER = '3.0'; // for cache busting
const FC_AUTOLOAN_PLUGIN_NAME = 'AC Auto Loan Calculator';
const FC_AUTOLOAN_CSS_SCOPED_RESET = 'dist/css/bootstrap-reboot-scoped.css';
const FC_AUTOLOAN_CSS_MAIN = 'dist/css/accurate-calculators.css';
const FC_AUTOLOAN_CSS_CUSTOM = 'dist/css/accurate-calculators-custom.css';
const FC_AUTOLOAN_JS_ENTRY = 'dist/js/interface.AUTO-LOAN.gpl.js';
const FC_AUTOLOAN_DOWNLOAD_URL = 'https://accuratecalculators.com/plugins/ZIPs/fc-auto-loan-calculator.3.0.zip';
const FC_AUTOLOAN_DERIVATIVE_OF = 'https://accuratecalculators.com/auto-loan-calculator';

const FC_AUTOLOAN_TIME_OUT = 15; // seconds



// Define constants for easy migration across plugins
const FC_AUTOLOAN_PLUGIN_AUTHOR = 'AccurateCalculators.com'; // Plugin author
const FC_AUTOLOAN_PLUGIN_AUTHOR_HOMEPAGE = 'https://accuratecalculators.com/contact';
const FC_AUTOLOAN_PLUGIN_HOMEPAGE = 'https://accuratecalculators.com/calculator-plugins/auto-loan-plugin';
// for fallback only
const FC_AUTOLOAN_PLUGIN_DESCRIPTION = '';

// The following consts must be kept in sync with the CSS variables
if (!defined('THEME_BASE_FONT_SIZE')) {
define('THEME_BASE_FONT_SIZE', '16px');
}

if (!defined('CALCULATOR_MIN_WIDTH_TINY')) {
define('CALCULATOR_MIN_WIDTH_TINY', '150px');
}

if (!defined('CALCULATOR_MAX_WIDTH_TINY')) {
define('CALCULATOR_MAX_WIDTH_TINY', '250px');
}

if (!defined('CALCULATOR_MIN_WIDTH_SMALL')) {
define('CALCULATOR_MIN_WIDTH_SMALL', '200px');
}

if (!defined('CALCULATOR_MAX_WIDTH_SMALL')) {
define('CALCULATOR_MAX_WIDTH_SMALL', '300px');
}

if (!defined('CALCULATOR_MIN_WIDTH_MEDIUM')) {
define('CALCULATOR_MIN_WIDTH_MEDIUM', '200px');
}

if (!defined('CALCULATOR_MAX_WIDTH_MEDIUM')) {
define('CALCULATOR_MAX_WIDTH_MEDIUM', '400px');
}

if (!defined('CALCULATOR_MIN_WIDTH_LARGE')) {
define('CALCULATOR_MIN_WIDTH_LARGE', '200px');
}

if (!defined('CALCULATOR_MAX_WIDTH_LARGE')) {
define('CALCULATOR_MAX_WIDTH_LARGE', '440px');
}

// Globals -

// prevent duplicate modals from being loaded
global $ac_rendered_modals;
// prevent duplicate conventions from being loaded
global $ac_rendered_conventions;

// Initialize the global array if not already set
if (!isset($ac_rendered_modals)) {
$ac_rendered_modals = array();
}
// Initialize global conventions if not set
if (!isset($ac_rendered_conventions)) {
$ac_rendered_conventions = false;
}


/** Main-file paths remain stable when implementation moves into includes/. */
const FC_AUTOLOAN_PLUGIN_FILE = __FILE__;
define('FC_AUTOLOAN_PLUGIN_DIR', __DIR__ . '/');

require_once FC_AUTOLOAN_PLUGIN_DIR . 'includes/configuration.php';
require_once FC_AUTOLOAN_PLUGIN_DIR . 'includes/validation.php';
require_once FC_AUTOLOAN_PLUGIN_DIR . 'includes/options.php';
require_once FC_AUTOLOAN_PLUGIN_DIR . 'includes/styles.php';
require_once FC_AUTOLOAN_PLUGIN_DIR . 'includes/rendering.php';
require_once FC_AUTOLOAN_PLUGIN_DIR . 'includes/admin.php';
require_once FC_AUTOLOAN_PLUGIN_DIR . 'includes/assets.php';
require_once FC_AUTOLOAN_PLUGIN_DIR . 'includes/integration.php';
require_once FC_AUTOLOAN_PLUGIN_DIR . 'includes/blocks.php';

/** Legacy entry point: direct/widget calls echo; shortcodes return content + GUI. */
function show_fcautoloan_plugin($options = array(), $content = null, $code = "")
{
fc_autoloan_enqueue_calculator_scripts();
$shortcode = fc_autoloan_is_shortcode($options, $code);
$config = fc_autoloan_resolve_legacy_options($options, $shortcode);
fc_autoloan_enqueue_calculator_styles($config);
$html = fc_autoloan_render_calculator(fc_autoloan_build_view_model($config));
if ($shortcode) {
return is_null($content) ? $html : $content . $html;
}
echo $html;
}