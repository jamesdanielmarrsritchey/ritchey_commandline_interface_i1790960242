<?php
// Description: Selects the first compatible global function declaration found in a PHP source file.
declare(strict_types=1); // Enable strict PHP type checking for this file.

function fun_4a1f9bd0_select_first_function($var_4a1f9bd0_source_content_str) // Selects the first compatible global function declaration found in a PHP source file.
{ // Begin the select first function function.
    if (is_string($var_4a1f9bd0_source_content_str) === FALSE) { // Check is_string(source content) is false.
        return array('success' => FALSE, 'definition' => NULL, 'error' => 'The PHP source content must be a string.'); // Return a failure result with the associated error information.
    } // End the current block.
    $var_4a1f9bd0_definitions_arr = fun_c049db77_scan_function_file($var_4a1f9bd0_source_content_str); // Call scan function file and store the result in definitions.
    if (count($var_4a1f9bd0_definitions_arr) === 0) { // Check count(definitions) === 0.
        return array('success' => FALSE, 'definition' => NULL, 'error' => 'No global named PHP function with a PARAMETERS declaration was found in the source file.'); // Return a failure result with the associated error information.
    } // End the current block.
    $var_4a1f9bd0_definition_arr = $var_4a1f9bd0_definitions_arr[0]; // Set definition using definitions[0].
    if (count($var_4a1f9bd0_definition_arr['errors']) > 0) { // Check count(definition['errors']) > 0.
        return array('success' => FALSE, 'definition' => NULL, 'error' => implode(' ', $var_4a1f9bd0_definition_arr['errors'])); // Return a failure result with the associated error information.
    } // End the current block.
    return array('success' => TRUE, 'definition' => $var_4a1f9bd0_definition_arr, 'error' => ''); // Return the successful result and its associated data.
} // End the current block.
