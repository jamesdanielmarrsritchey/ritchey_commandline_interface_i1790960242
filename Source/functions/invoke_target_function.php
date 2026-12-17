<?php
// Description: Invokes the validated target function while capturing ordinary output and rendering its return value.
declare(strict_types=1); // Enable strict PHP type checking for this file.

function fun_6bd31470_invoke_target_function($var_6bd31470_function_name_uns, $var_6bd31470_positional_arguments_uns) // Invokes the validated target function while capturing ordinary output and rendering its return value.
{ // Begin the invoke target function function.
    if (is_string($var_6bd31470_function_name_uns) === FALSE || $var_6bd31470_function_name_uns === '') { // Check is_string(function name) is false || function name === ''.
        return array('success' => FALSE, 'output' => '', 'rendered_return' => '', 'error' => 'The target function name must be a non-empty string.'); // Return a failure result with the associated error information.
    } else { // Handle the alternative case.
        $var_6bd31470_function_name_str = $var_6bd31470_function_name_uns; // Copy function name into function name.
    } // End the current block.

    if (is_array($var_6bd31470_positional_arguments_uns) === FALSE) { // Check is_array(positional arguments) is false.
        return array('success' => FALSE, 'output' => '', 'rendered_return' => '', 'error' => 'The positional argument collection must be an array.'); // Return a failure result with the associated error information.
    } else { // Handle the alternative case.
        $var_6bd31470_positional_arguments_arr = $var_6bd31470_positional_arguments_uns; // Copy positional arguments into positional arguments.
    } // End the current block.

    if (function_exists($var_6bd31470_function_name_str) === FALSE) { // Check function_exists(function name) is false.
        return array('success' => FALSE, 'output' => '', 'rendered_return' => '', 'error' => 'The target function is not loaded: ' . $var_6bd31470_function_name_str); // Return a failure result with the associated error information.
    } // End the current block.

    ob_start(); // Begin buffering ordinary output emitted by PHP code.
    try { // Attempt the operation while allowing exceptions to be handled.
        $var_6bd31470_return_value_uns = call_user_func_array($var_6bd31470_function_name_str, $var_6bd31470_positional_arguments_arr); // Set return value using call_user_func_array(function name, positional arguments).
    } catch (Throwable $var_6bd31470_exception_obj) { // Handle a failure thrown by the target PHP code.
        $var_6bd31470_output_str = (string) ob_get_clean(); // Collect the captured output and close the output buffer.
        return array('success' => FALSE, 'output' => $var_6bd31470_output_str, 'rendered_return' => '', 'error' => 'The target function failed: ' . $var_6bd31470_exception_obj->getMessage()); // Return a failure result with the associated error information.
    } // End the current block.
    $var_6bd31470_output_str = (string) ob_get_clean(); // Collect the captured output and close the output buffer.
    return array('success' => TRUE, 'output' => $var_6bd31470_output_str, 'rendered_return' => fun_67dd6e31_render_value($var_6bd31470_return_value_uns), 'error' => ''); // Return the successful result and its associated data.
} // End the current block.
