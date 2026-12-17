<?php
// Description: Validates converted values against the loaded PHP signature and builds an ordered positional call list.
declare(strict_types=1); // Enable strict PHP type checking for this file.

function fun_7be62fc1_build_positional_arguments($var_7be62fc1_converted_arguments_arr, $var_7be62fc1_declared_parameters_arr, $var_7be62fc1_contract_arr) // Validates converted values against the loaded PHP signature and builds an ordered positional call list.
{ // Begin the build positional arguments function.
    if (is_array($var_7be62fc1_converted_arguments_arr) === FALSE || is_array($var_7be62fc1_declared_parameters_arr) === FALSE || is_array($var_7be62fc1_contract_arr) === FALSE) { // Check is_array(converted arguments) is false || is_array(declared parameters) is false || is_array(contract) is false.
        return array('success' => FALSE, 'arguments' => array(), 'errors' => array('Converted arguments, declared parameters, and contract data must be arrays.')); // Return a failure result with the associated error information.
    } // End the current block.
    $var_7be62fc1_errors_arr = array(); // Initialize the errors collection.

    foreach ($var_7be62fc1_converted_arguments_arr as $var_7be62fc1_name_str => $var_7be62fc1_value_uns) { // Iterate over converted arguments.
        $var_7be62fc1_actual_type_str = $var_7be62fc1_contract_arr['actual_types'][$var_7be62fc1_name_str] ?? ''; // Set actual type using contract['actual_types'][name] ?? ''.
        if (fun_8a0f9153_validate_value_php_type($var_7be62fc1_value_uns, $var_7be62fc1_actual_type_str) === FALSE) { // Check validate value php type(value, actual type) is false.
            $var_7be62fc1_errors_arr[] = '--' . $var_7be62fc1_name_str . ' does not satisfy the actual PHP parameter type ' . $var_7be62fc1_actual_type_str . '.'; // Append the error message to errors.
        } // End the current block.
    } // End the current block.

    if (count($var_7be62fc1_errors_arr) > 0) { // Check count(errors) > 0.
        return array('success' => FALSE, 'arguments' => array(), 'errors' => $var_7be62fc1_errors_arr); // Return a failure result with the associated error information.
    } // End the current block.

    $var_7be62fc1_ordered_parameters_arr = array(); // Build a list in the actual PHP signature order, not comment order.
    foreach (array_keys($var_7be62fc1_contract_arr['actual_types']) as $var_7be62fc1_name_str) { // Iterate through the names in Reflection order.
        $var_7be62fc1_ordered_parameters_arr[] = $var_7be62fc1_declared_parameters_arr[$var_7be62fc1_name_str]; // Append the matching declaration metadata.
    } // End the signature-order loop.
    $var_7be62fc1_last_supplied_index_num = -1; // Set last supplied index to -1.
    foreach ($var_7be62fc1_ordered_parameters_arr as $var_7be62fc1_index_num => $var_7be62fc1_parameter_arr) { // Iterate over ordered parameters.
        if (array_key_exists($var_7be62fc1_parameter_arr['name'], $var_7be62fc1_converted_arguments_arr) === TRUE) { // Check array_key_exists(parameter['name'], converted arguments) is true.
            $var_7be62fc1_last_supplied_index_num = $var_7be62fc1_index_num; // Copy index into last supplied index.
        } // End the current block.
    } // End the current block.

    $var_7be62fc1_positional_arr = array(); // Initialize the positional collection.
    for ($var_7be62fc1_index_num = 0; $var_7be62fc1_index_num <= $var_7be62fc1_last_supplied_index_num; $var_7be62fc1_index_num++) { // Iterate over the indexed entries using the stated bounds.
        $var_7be62fc1_parameter_arr = $var_7be62fc1_ordered_parameters_arr[$var_7be62fc1_index_num]; // Set parameter using ordered parameters[index].
        $var_7be62fc1_name_str = $var_7be62fc1_parameter_arr['name']; // Set name using parameter['name'].
        if (array_key_exists($var_7be62fc1_name_str, $var_7be62fc1_converted_arguments_arr) === TRUE) { // Check array_key_exists(name, converted arguments) is true.
            $var_7be62fc1_positional_arr[] = $var_7be62fc1_converted_arguments_arr[$var_7be62fc1_name_str]; // Append the next value to positional.
            continue; // Proceed to the next iteration without processing the current entry further.
        } // End the current block.
        $var_7be62fc1_default_arr = $var_7be62fc1_contract_arr['defaults'][$var_7be62fc1_name_str] ?? array('available' => FALSE, 'value' => NULL); // Set default using contract['defaults'][name] ?? array('available' => FALSE, 'value' => NULL).
        if ($var_7be62fc1_default_arr['available'] === TRUE) { // Check default['available'] is true.
            $var_7be62fc1_positional_arr[] = $var_7be62fc1_default_arr['value']; // Append the next value to positional.
            continue; // Proceed to the next iteration without processing the current entry further.
        } // End the current block.
        $var_7be62fc1_errors_arr[] = 'Could not fill omitted parameter --' . $var_7be62fc1_name_str . ' before a later supplied argument because the PHP signature provides no default.'; // Append the error message to errors.
    } // End the current block.

    return array('success' => count($var_7be62fc1_errors_arr) === 0, 'arguments' => $var_7be62fc1_positional_arr, 'errors' => $var_7be62fc1_errors_arr); // Return the collected result fields to the caller.
} // End the current block.
