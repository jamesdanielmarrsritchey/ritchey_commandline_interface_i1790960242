<?php
// Description: Converts supported boolean option values into a PHP boolean value.
declare(strict_types=1); // Enable strict PHP type checking for this file.

function fun_e62b0a4d_convert_boolean($var_e62b0a4d_value_uns) // Converts supported boolean option values into a PHP boolean value.
{ // Begin the convert boolean function.
    if (is_bool($var_e62b0a4d_value_uns) === TRUE) { // Check is_bool(value) is true.
        return array('success' => TRUE, 'value' => $var_e62b0a4d_value_uns, 'error' => ''); // Return the successful result and its associated data.
    } elseif (is_string($var_e62b0a4d_value_uns) === FALSE) { // Check is_string(value) is false.
        return array('success' => FALSE, 'value' => NULL, 'error' => 'Expected a boolean value: true, TRUE, t, false, FALSE, or f.'); // Return a failure result with the associated error information.
    } // End the current block.

    $var_e62b0a4d_normalized_str = strtolower($var_e62b0a4d_value_uns); // Normalize the source string to lowercase.
    if ($var_e62b0a4d_normalized_str === 'true' || $var_e62b0a4d_normalized_str === 't') { // Check normalized === 'true' || normalized === 't'.
        return array('success' => TRUE, 'value' => TRUE, 'error' => ''); // Return the successful result and its associated data.
    } elseif ($var_e62b0a4d_normalized_str === 'false' || $var_e62b0a4d_normalized_str === 'f') { // Check normalized === 'false' || normalized === 'f'.
        return array('success' => TRUE, 'value' => FALSE, 'error' => ''); // Return the successful result and its associated data.
    } else { // Handle the alternative case.
        return array('success' => FALSE, 'value' => NULL, 'error' => 'Expected a boolean value: true, TRUE, t, false, FALSE, or f.'); // Return a failure result with the associated error information.
    } // End the current block.
} // End the current block.
