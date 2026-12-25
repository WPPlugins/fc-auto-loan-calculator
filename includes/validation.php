<?php
/** Internal implementation for the AC Auto Loan Calculator. */

if (!function_exists('fc_autoloan_validate_yes_no')) {
	function fc_autoloan_validate_yes_no($value, $default = 'No', $option_name = null)
	{
		$value = strtolower(sanitize_text_field($value));
		return ($value === 'yes') ? 'Yes' : 'No';
	}
}

if (!function_exists('fc_autoloan_validate_size')) {
	function fc_autoloan_validate_size($value, $default = 'large', $option_name = null)
	{
		$value = strtolower(sanitize_text_field($value));
		$allowed_sizes = array('tiny', 'small', 'medium', 'large');
		return in_array($value, $allowed_sizes) ? $value : $default;
	}
}

if (!function_exists('fc_autoloan_validate_numeric')) {
	function fc_autoloan_validate_numeric($value, $default = '0', $option_name = null)
	{
		$value = sanitize_text_field($value);
		if (is_numeric($value) && $value >= 0) {
			return $value;
		} else {
			if ($option_name) {
				echo __('Please enter a valid number greater than 0 for', 'fc-auto-loan-calculator') . " \"$option_name.\"<br>";
			}
			return $default;
		}
	}
}

if (!function_exists('fc_autoloan_validate_text')) {
	function fc_autoloan_validate_text($value, $default = '', $option_name = null)
	{
		return preg_replace("/[^\w#&'\-,. ]/", '', $value);
	}
}

if (!function_exists('fc_autoloan_validate_color')) {
	function fc_autoloan_validate_color($value, $default = '#000000', $option_name = null)
	{
		$value = sanitize_text_field($value);
		if (preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $value) || preg_match('/^rgba?\([\d\s.,]+\)$/', $value)) {
			return $value;
		} else {
			return $default; // Default to black if invalid
		}
	}
}

if (!function_exists('fc_autoloan_validate_dimension')) {
	function fc_autoloan_validate_dimension($value, $default = '0', $option_name = null)
	{
		$value = sanitize_text_field($value);
		if (preg_match('/^\d+(\.\d+)?(px|em|rem|%)$/', $value)) {
			return $value;
		} else {
			return $default; // Default to '0' if invalid
		}
	}
}

if (!function_exists('fc_autoloan_validate_font_stack')) {
	function fc_autoloan_validate_font_stack($value, $default = '', $option_name = null)
	{
		return sanitize_text_field($value);
	}
}

if (!function_exists('fc_autoloan_validate_shadow')) {
	function fc_autoloan_validate_shadow($value, $default = '', $option_name = null)
	{
		return sanitize_text_field($value);
	}
}

if (!function_exists('fc_autoloan_get_processed_option')) {
	function fc_autoloan_get_processed_option($option_name, $keys, $sources, $default, $validation_func = null)
	{
		$value = null;
		foreach ($keys as $key) {
			foreach ($sources as $source) {
				if (isset($source[$key])) {
					$value = $source[$key];
					break 2;
				}
			}
		}
		if ($value === null) {
			$value = $default;
		}
		if ($validation_func) {
			$value = $validation_func($value, $default, $option_name);
		}
		return $value;
	}
}

function fc_autoloan_validate_loan_numeric($value, $default, $option_name)
{
	return fc_autoloan_validate_numeric($value, '0', $option_name);
}

function fc_autoloan_validate_digits($value, $default, $option_name)
{
	$value = sanitize_text_field($value);
	return ctype_digit($value) ? $value : $default;
}
