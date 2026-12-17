<?php
// Description: Interactively prompts for each declared function parameter and validates each entered value, including comma-separated array input.
declare(strict_types=1); // Enable strict PHP type checking for this file.

function fun_821ef319_prompt_function_arguments($var_821ef319_declared_parameters_arr, $var_821ef319_contract_arr, $var_821ef319_display_errors_boo = TRUE, $var_821ef319_display_output_boo = TRUE) // Interactively prompts for each declared function parameter and validates each entered value, including comma-separated array input.
{ // Begin the prompt function arguments function.
    if (is_array($var_821ef319_declared_parameters_arr) === FALSE || is_array($var_821ef319_contract_arr) === FALSE || is_bool($var_821ef319_display_errors_boo) === FALSE || is_bool($var_821ef319_display_output_boo) === FALSE) { // Check is_array(declared parameters) is false || is_array(contract) is false || is_bool(display errors) is false || is_bool(display output) is false.
        return array('success' => FALSE, 'arguments' => array(), 'errors' => array('Declared parameters and contract data must be arrays, and display_errors and display_output must be booleans.')); // Return a failure result with the associated error information.
    } // End the current block.
    $var_821ef319_arguments_arr = array(); // Initialize the arguments collection.
    $var_821ef319_errors_arr = array(); // Initialize the errors collection.

    foreach ($var_821ef319_declared_parameters_arr as $var_821ef319_name_str => $var_821ef319_parameter_arr) { // Iterate over declared parameters.
        while (TRUE) { // Repeat the interactive input loop until a valid value is accepted.
            $var_821ef319_prompt_str = $var_821ef319_name_str . ' [' . $var_821ef319_parameter_arr['status'] . ', ' . $var_821ef319_parameter_arr['type'] . ']'; // Set prompt using name . ' [' . parameter['status'] . ', ' . parameter['type'] . ']'.
            if ($var_821ef319_parameter_arr['type'] === 'array') { // Check parameter['type'] === 'array'.
                $var_821ef319_prompt_str .= ' (comma-separated list accepted)'; // Set prompt using ' (comma-separated list accepted)'.
            } // End the current block.
            if ($var_821ef319_parameter_arr['status'] === 'optional') { // Check parameter['status'] === 'optional'.
                $var_821ef319_prompt_str .= ' (press Enter to skip)'; // Set prompt using ' (press Enter to skip)'.
            } // End the current block.
            $var_821ef319_prompt_str .= ': '; // Set prompt using ': '.
            if ($var_821ef319_display_output_boo === TRUE) { // Suppress prompts when ordinary output is disabled.
                fwrite(STDOUT, $var_821ef319_prompt_str); // Display the prompt before reading the next input.
            } // End the prompt visibility check.
            $var_821ef319_input_uns = fgets(STDIN); // Read the next line of input from standard input.
            if ($var_821ef319_input_uns === FALSE) { // Check input is false.
                $var_821ef319_errors_arr[] = 'Input ended before a value could be read for ' . $var_821ef319_name_str . '.'; // Append the error message to errors.
                return array('success' => FALSE, 'arguments' => $var_821ef319_arguments_arr, 'errors' => $var_821ef319_errors_arr); // Return a failure result with the associated error information.
            } // End the current block.
            $var_821ef319_input_str = rtrim($var_821ef319_input_uns, PHP_EOL); // Trim the specified characters from the source value into input.

            if ($var_821ef319_input_str === '' && $var_821ef319_parameter_arr['status'] === 'optional') { // Check input === '' && parameter['status'] === 'optional'.
                break; // Stop the current loop.
            } // End the current block.
            if ($var_821ef319_input_str === '' && $var_821ef319_parameter_arr['status'] === 'required') { // Check input === '' && parameter['status'] === 'required'.
                if ($var_821ef319_display_errors_boo === TRUE) { // Check display errors is true.
                    fwrite(STDERR, 'A value is required for ' . $var_821ef319_name_str . '.' . PHP_EOL); // Write the message to standard error.
                } // End the current block.
                continue; // Proceed to the next iteration without processing the current entry further.
            } // End the current block.

            $var_821ef319_allow_unprefixed_array_list_boo = $var_821ef319_parameter_arr['type'] === 'array'; // Set allow unprefixed array list using parameter['type'] === 'array'.
            $var_821ef319_conversion_arr = fun_f73c19be_convert_function_argument($var_821ef319_input_str, $var_821ef319_parameter_arr['type'], $var_821ef319_allow_unprefixed_array_list_boo); // Call convert function argument and store the result in conversion.
            if ($var_821ef319_conversion_arr['success'] === FALSE) { // Check conversion['success'] is false.
                if ($var_821ef319_display_errors_boo === TRUE) { // Check display errors is true.
                    fwrite(STDERR, $var_821ef319_conversion_arr['error'] . PHP_EOL); // Write the message to standard error.
                } // End the current block.
                continue; // Proceed to the next iteration without processing the current entry further.
            } // End the current block.

            $var_821ef319_actual_type_str = $var_821ef319_contract_arr['actual_types'][$var_821ef319_name_str] ?? ''; // Set actual type using contract['actual_types'][name] ?? ''.
            if (fun_8a0f9153_validate_value_php_type($var_821ef319_conversion_arr['value'], $var_821ef319_actual_type_str) === FALSE) { // Check validate value php type(conversion['value'], actual type) is false.
                if ($var_821ef319_display_errors_boo === TRUE) { // Check display errors is true.
                    fwrite(STDERR, 'The value does not satisfy the actual PHP parameter type ' . $var_821ef319_actual_type_str . '.' . PHP_EOL); // Write the message to standard error.
                } // End the current block.
                continue; // Proceed to the next iteration without processing the current entry further.
            } // End the current block.

            $var_821ef319_arguments_arr[$var_821ef319_name_str] = $var_821ef319_conversion_arr['value']; // Set arguments at the indicated key using conversion['value'].
            break; // Stop the current loop.
        } // End the current block.
    } // End the current block.

    return array('success' => TRUE, 'arguments' => $var_821ef319_arguments_arr, 'errors' => array()); // Return the successful result and its associated data.
} // End the current block.
