<?php
/** Internal implementation for the AC Auto Loan Calculator. */

function fc_autoloan_activate()
{
	update_option('acautoloan_key', fc_autoloan_get_activation_defaults());
}

function fc_autoloan_show_widget($args)
{
	error_log('fc_autoloan_show_widget called with:');
	$before_widget = $args['before_widget'];
	$before_title = $args['before_title'];
	$after_title = $args['after_title'];
	$after_widget = $args['after_widget'];
	$options = get_option('acautoloan_key');
	$title = null;

	//production
	echo $before_widget;
	echo $before_title . $title . $after_title;

	show_fcautoloan_plugin($options);

	echo $after_widget;
} // fc_autoloan_show_widget

function fc_autoloan_init()
{
	// Load the plugin's .mo file
	load_plugin_textdomain('fc-auto-loan-calculator', false, basename(dirname(FC_AUTOLOAN_PLUGIN_FILE)) . '/languages/');
}

function fc_autoloan_register()
{
	$widget_ops = array('classname' => 'acautoloan_key', 'description' => __('AC Auto Loan Calculator by AccurateCalculators.com'));

	$name = __('AC Auto Loan Calculator Plugin');

	// Register WordPress Widgets for use in your themes sidebars.
	// You can also modify your theme and start Customizing Your Sidebar.
	// wp_register_sidebar_widget($id, $name, $output_callback, $options, $params, ... );
	wp_register_sidebar_widget('fcautoloanplugin', $name, 'fc_autoloan_show_widget', $widget_ops);

	// Draws the controls form on the WordPress's widget page in admin area
	// and saves the settings when the "Save" button is clicked
	// Registers widget control callback for customizing options.
	// wp_register_widget_control( int|string $id, string $name, callable $control_callback, array $options = array() )
	wp_register_widget_control('fcautoloanplugin', $name, 'fc_autoloan_show_admin_options');
} // fc_autoloan_register

// Hooks a function on to a specific action.

// Adds a hook for a shortcode tag.
// add_shortcode( 'fcloanplugin', 'show_fcloan_plugin' );

// Keep legacy registration order and hook priorities unchanged.
register_activation_hook(FC_AUTOLOAN_PLUGIN_FILE, 'fc_autoloan_activate');
add_action('wp_enqueue_scripts', 'fc_autoloan_enqueue_scripts');
add_action('init', 'fc_autoloan_init');
add_action('widgets_init', 'fc_autoloan_register');
add_shortcode('fcautoloanplugin', 'show_fcautoloan_plugin');
add_filter('script_loader_tag', 'fc_autoloan_add_module_to_js', 10, 3);
add_action('admin_enqueue_scripts', 'fc_autoloan_admin_styles');
