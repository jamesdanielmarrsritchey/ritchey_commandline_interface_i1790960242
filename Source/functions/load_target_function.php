<?php
// Description: Loads the target PHP file under output capture and validates the selected function's actual signature.
declare(strict_types=1); // Enable strict PHP type checking for this file.

function fun_5d9e1742_load_target_function($var_5d9e1742_source_file_str, $var_5d9e1742_definition_arr, $var_5d9e1742_display_errors_boo) // Loads the target PHP file under output capture and validates the selected function's actual signature.
{ // Begin the load target function function.
    if (is_string($var_5d9e1742_source_file_str) === FALSE || is_array($var_5d9e1742_definition_arr) === FALSE || is_bool($var_5d9e1742_display_errors_boo) === FALSE) { // Check is_string(source file) is false || is_array(definition) is false || is_bool(display errors) is false.
        return array('success' => FALSE, 'contract' => array(), 'include_output' => '', 'errors' => array('The source file must be a string, the function definition must be an array, and display_errors must be a boolean.')); // Return a failure result with the associated error information.
    } // End the current block.
    ini_set('display_errors', $var_5d9e1742_display_errors_boo === TRUE ? 'stderr' : '0'); // Configure PHP error display according to the application setting.
    ob_start(); // Begin buffering ordinary output emitted by PHP code.
    try { // Attempt the operation while allowing exceptions to be handled.
        require $var_5d9e1742_source_file_str; // Load and execute the selected trusted PHP source file.
    } catch (Throwable $var_5d9e1742_exception_obj) { // Handle a failure thrown by the target PHP code.
        $var_5d9e1742_output_str = (string) ob_get_clean(); // Collect the captured output and close the output buffer.
        return array('success' => FALSE, 'contract' => array(), 'include_output' => $var_5d9e1742_output_str, 'errors' => array('Loading the PHP function file failed: ' . $var_5d9e1742_exception_obj->getMessage())); // Return a failure result with the associated error information.
    } // End the current block.
    $var_5d9e1742_output_str = (string) ob_get_clean(); // Collect the captured output and close the output buffer.

    $var_5d9e1742_contract_arr = fun_56cc5c20_inspect_loaded_function($var_5d9e1742_definition_arr['name'], $var_5d9e1742_definition_arr['parameters']); // Call inspect loaded function and store the result in contract.
    if ($var_5d9e1742_contract_arr['success'] === FALSE) { // Check contract['success'] is false.
        return array('success' => FALSE, 'contract' => $var_5d9e1742_contract_arr, 'include_output' => $var_5d9e1742_output_str, 'errors' => $var_5d9e1742_contract_arr['errors']); // Return a failure result with the associated error information.
    } // End the current block.

    return array('success' => TRUE, 'contract' => $var_5d9e1742_contract_arr, 'include_output' => $var_5d9e1742_output_str, 'errors' => array()); // Return the successful result and its associated data.
} // End the current block.
