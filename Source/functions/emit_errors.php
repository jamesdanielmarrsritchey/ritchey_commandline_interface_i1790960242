<?php
// Description: Writes one or more application errors to STDERR when error display is enabled.
declare(strict_types=1); // Enable strict PHP type checking for this file.

function fun_78ee7f42_emit_errors($var_78ee7f42_errors_uns, $var_78ee7f42_display_errors_uns) // Writes one or more application errors to STDERR when error display is enabled.
{ // Begin the emit errors function.
    if (is_bool($var_78ee7f42_display_errors_uns) === FALSE) { // Check is_bool(display errors) is false.
        $var_78ee7f42_display_errors_boo = TRUE; // Set display errors to TRUE.
    } else { // Handle the alternative case.
        $var_78ee7f42_display_errors_boo = $var_78ee7f42_display_errors_uns; // Copy display errors into display errors.
    } // End the current block.

    if ($var_78ee7f42_display_errors_boo === FALSE) { // Check display errors is false.
        return; // Exit without emitting output.
    } // End the current block.

    if (is_array($var_78ee7f42_errors_uns) === FALSE) { // Check is_array(errors) is false.
        $var_78ee7f42_errors_arr = array($var_78ee7f42_errors_uns); // Set errors using array(errors).
    } else { // Handle the alternative case.
        $var_78ee7f42_errors_arr = $var_78ee7f42_errors_uns; // Copy errors into errors.
    } // End the current block.

    foreach ($var_78ee7f42_errors_arr as $var_78ee7f42_error_uns) { // Iterate over errors.
        fwrite(STDERR, 'Error: ' . (string) $var_78ee7f42_error_uns . PHP_EOL); // Write the message to standard error.
    } // End the current block.
} // End the current block.
