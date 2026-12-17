<?php
// Description: Resolves the target function file from source_file or the project's default configuration file.
declare(strict_types=1); // Enable strict PHP type checking for this file.

function fun_2ea317c8_resolve_source_file($var_2ea317c8_application_options_uns, $var_2ea317c8_project_root_uns) // Resolves the target function file from source_file or the project's default configuration file.
{ // Begin the resolve source file function.
    if (is_array($var_2ea317c8_application_options_uns) === FALSE) { // Check is_array(application options) is false.
        return array('success' => FALSE, 'path' => '', 'error' => 'Application options must be supplied as an array.'); // Return a failure result with the associated error information.
    } else { // Handle the alternative case.
        $var_2ea317c8_application_options_arr = $var_2ea317c8_application_options_uns; // Copy application options into application options.
    } // End the current block.

    if (is_string($var_2ea317c8_project_root_uns) === FALSE || trim($var_2ea317c8_project_root_uns) === '') { // Check is_string(project root) is false || trim(project root) === ''.
        return array('success' => FALSE, 'path' => '', 'error' => 'The project root must be a non-empty string.'); // Return a failure result with the associated error information.
    } else { // Handle the alternative case.
        $var_2ea317c8_project_root_str = $var_2ea317c8_project_root_uns; // Copy project root into project root.
    } // End the current block.

    if (array_key_exists('source_file', $var_2ea317c8_application_options_arr) === TRUE && $var_2ea317c8_application_options_arr['source_file'] !== NULL && $var_2ea317c8_application_options_arr['source_file'] !== '') { // Check array_key_exists('source_file', application options) is true && application options['source_file'] !== NULL && application options['source_file'] !== ''.
        if (is_string($var_2ea317c8_application_options_arr['source_file']) === FALSE) { // Check is_string(application options['source_file']) is false.
            return array('success' => FALSE, 'path' => '', 'error' => 'The source_file application option must resolve to a path string. Use -source_file when the literal value must remain a string.'); // Return a failure result with the associated error information.
        } else { // Handle the alternative case.
            $var_2ea317c8_source_file_str = $var_2ea317c8_application_options_arr['source_file']; // Set source file using application options['source_file'].
        } // End the current block.
        if (is_file($var_2ea317c8_source_file_str) === FALSE || is_readable($var_2ea317c8_source_file_str) === FALSE) { // Check is_file(source file) is false || is_readable(source file) is false.
            return array('success' => FALSE, 'path' => '', 'error' => 'The supplied source_file path is not a readable file: ' . $var_2ea317c8_source_file_str); // Return a failure result with the associated error information.
        } else { // Handle the alternative case.
            $var_2ea317c8_real_path_uns = realpath($var_2ea317c8_source_file_str); // Set real path using realpath(source file).
            return array('success' => TRUE, 'path' => $var_2ea317c8_real_path_uns === FALSE ? $var_2ea317c8_source_file_str : $var_2ea317c8_real_path_uns, 'error' => ''); // Return the successful result and its associated data.
        } // End the current block.
    } // End the current block.

    $var_2ea317c8_configuration_file_str = rtrim($var_2ea317c8_project_root_str, '/\\') . '/Source/Configuration Files/Function Path.conf'; // Trim the specified characters from the source value into configuration file.
    $var_2ea317c8_configuration_arr = fun_91bd2c54_parse_labeled_file($var_2ea317c8_configuration_file_str); // Call parse labeled file and store the result in configuration.
    if ($var_2ea317c8_configuration_arr['success'] === FALSE) { // Check configuration['success'] is false.
        return array('success' => FALSE, 'path' => '', 'error' => 'Could not read the default function-path configuration: ' . implode(' ', $var_2ea317c8_configuration_arr['errors'])); // Return a failure result with the associated error information.
    } else { // Handle the alternative case.
        $var_2ea317c8_configured_path_str = trim((string) $var_2ea317c8_configuration_arr['entries']['Content']); // Trim the specified characters from the source value into configured path.
    } // End the current block.

    $var_2ea317c8_relative_prefix_str = 'Relative Path: '; // Set relative prefix using 'Relative Path: '.
    $var_2ea317c8_absolute_prefix_str = 'Absolute Path: '; // Set absolute prefix using 'Absolute Path: '.

    if (str_starts_with($var_2ea317c8_configured_path_str, $var_2ea317c8_relative_prefix_str) === TRUE) { // Check str_starts_with(configured path, relative prefix) is true.
        $var_2ea317c8_relative_path_str = substr($var_2ea317c8_configured_path_str, strlen($var_2ea317c8_relative_prefix_str)); // Extract the specified substring into relative path.
        $var_2ea317c8_source_file_str = rtrim($var_2ea317c8_project_root_str, '/\\') . '/' . ltrim($var_2ea317c8_relative_path_str, '/\\'); // Trim the specified characters from the source value into source file.
    } elseif (str_starts_with($var_2ea317c8_configured_path_str, $var_2ea317c8_absolute_prefix_str) === TRUE) { // Check str_starts_with(configured path, absolute prefix) is true.
        $var_2ea317c8_source_file_str = substr($var_2ea317c8_configured_path_str, strlen($var_2ea317c8_absolute_prefix_str)); // Extract the specified substring into source file.
    } else { // Handle the alternative case.
        return array('success' => FALSE, 'path' => '', 'error' => 'The Content value in Function Path.conf must begin with "Relative Path: " or "Absolute Path: ".'); // Return a failure result with the associated error information.
    } // End the current block.

    if (is_file($var_2ea317c8_source_file_str) === FALSE || is_readable($var_2ea317c8_source_file_str) === FALSE) { // Check is_file(source file) is false || is_readable(source file) is false.
        return array('success' => FALSE, 'path' => '', 'error' => 'The configured function path is not a readable file: ' . $var_2ea317c8_source_file_str); // Return a failure result with the associated error information.
    } else { // Handle the alternative case.
        $var_2ea317c8_real_path_uns = realpath($var_2ea317c8_source_file_str); // Set real path using realpath(source file).
        return array('success' => TRUE, 'path' => $var_2ea317c8_real_path_uns === FALSE ? $var_2ea317c8_source_file_str : $var_2ea317c8_real_path_uns, 'error' => ''); // Return the successful result and its associated data.
    } // End the current block.
} // End the current block.
