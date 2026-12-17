<?php
// Description: Validates function option names and converts supplied values using the declared public parameter contract.
declare(strict_types=1); // Enable strict PHP type checking for this file.

function fun_3c07a8e1_convert_supplied_arguments($var_3c07a8e1_function_options_uns, $var_3c07a8e1_declared_parameters_uns, $var_3c07a8e1_prefixes_uns = array()) // Validates function option names and converts supplied values using the declared public parameter contract.
{ // Begin the convert supplied arguments function.
    if (is_array($var_3c07a8e1_function_options_uns) === FALSE || is_array($var_3c07a8e1_declared_parameters_uns) === FALSE || is_array($var_3c07a8e1_prefixes_uns) === FALSE) { // Check is_array(function options) is false || is_array(declared parameters) is false || is_array(prefixes) is false.
        return array('success' => FALSE, 'arguments' => array(), 'errors' => array('Function options, parameter declarations, and option prefixes must be arrays.')); // Return a failure result with the associated error information.
    } else { // Handle the alternative case.
        $var_3c07a8e1_function_options_arr = $var_3c07a8e1_function_options_uns; // Copy function options into function options.
        $var_3c07a8e1_declared_parameters_arr = $var_3c07a8e1_declared_parameters_uns; // Copy declared parameters into declared parameters.
        $var_3c07a8e1_prefixes_arr = $var_3c07a8e1_prefixes_uns; // Copy prefixes into prefixes.
    } // End the current block.

    $var_3c07a8e1_errors_arr = array(); // Initialize the errors collection.
    $var_3c07a8e1_converted_arr = array(); // Initialize the converted collection.

    foreach ($var_3c07a8e1_function_options_arr as $var_3c07a8e1_option_name_str => $var_3c07a8e1_raw_value_uns) { // Iterate over function options.
        if (isset($var_3c07a8e1_declared_parameters_arr[$var_3c07a8e1_option_name_str]) === FALSE) { // Check isset(declared parameters[option name]) is false.
            $var_3c07a8e1_prefix_str = $var_3c07a8e1_prefixes_arr[$var_3c07a8e1_option_name_str] ?? '--'; // Set prefix using prefixes[option name] ?? '--'.
            $var_3c07a8e1_errors_arr[] = 'Unknown function parameter option: ' . $var_3c07a8e1_prefix_str . $var_3c07a8e1_option_name_str; // Append the error message to errors.
        } // End the current block.
    } // End the current block.

    foreach ($var_3c07a8e1_declared_parameters_arr as $var_3c07a8e1_parameter_name_str => $var_3c07a8e1_parameter_arr) { // Iterate over declared parameters.
        if (($var_3c07a8e1_parameter_arr['status'] ?? '') === 'required' && array_key_exists($var_3c07a8e1_parameter_name_str, $var_3c07a8e1_function_options_arr) === FALSE) { // Check (parameter['status'] ?? '') === 'required' && array_key_exists(parameter name, function options) is false.
            $var_3c07a8e1_errors_arr[] = 'Missing required function parameter option: --' . $var_3c07a8e1_parameter_name_str . ' or ++' . $var_3c07a8e1_parameter_name_str; // Append the error message to errors.
        } // End the current block.
    } // End the current block.

    foreach ($var_3c07a8e1_function_options_arr as $var_3c07a8e1_option_name_str => $var_3c07a8e1_raw_value_uns) { // Iterate over function options.
        if (isset($var_3c07a8e1_declared_parameters_arr[$var_3c07a8e1_option_name_str]) === FALSE) { // Check isset(declared parameters[option name]) is false.
            continue; // Proceed to the next iteration without processing the current entry further.
        } // End the current block.
        $var_3c07a8e1_declared_type_str = $var_3c07a8e1_declared_parameters_arr[$var_3c07a8e1_option_name_str]['type']; // Set declared type using declared parameters[option name]['type'].
        $var_3c07a8e1_conversion_arr = fun_f73c19be_convert_function_argument($var_3c07a8e1_raw_value_uns, $var_3c07a8e1_declared_type_str); // Call convert function argument and store the result in conversion.
        if ($var_3c07a8e1_conversion_arr['success'] === FALSE) { // Check conversion['success'] is false.
            $var_3c07a8e1_prefix_str = $var_3c07a8e1_prefixes_arr[$var_3c07a8e1_option_name_str] ?? '--'; // Set prefix using prefixes[option name] ?? '--'.
            $var_3c07a8e1_errors_arr[] = $var_3c07a8e1_prefix_str . $var_3c07a8e1_option_name_str . ': ' . $var_3c07a8e1_conversion_arr['error']; // Append the error message to errors.
            continue; // Proceed to the next iteration without processing the current entry further.
        } // End the current block.
        $var_3c07a8e1_converted_arr[$var_3c07a8e1_option_name_str] = $var_3c07a8e1_conversion_arr['value']; // Set converted at the indicated key using conversion['value'].
    } // End the current block.

    return array('success' => count($var_3c07a8e1_errors_arr) === 0, 'arguments' => $var_3c07a8e1_converted_arr, 'errors' => $var_3c07a8e1_errors_arr); // Return the collected result fields to the caller.
} // End the current block.
