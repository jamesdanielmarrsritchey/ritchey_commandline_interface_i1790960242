<?php
// Description: Parses RPOS application and target-function options without depending on their order.
declare(strict_types=1); // Enable strict PHP type checking for this file.

function fun_a17d42c1_parse_commandline($var_a17d42c1_argv_arr, $var_a17d42c1_allow_function_options_boo = TRUE) // Parses RPOS application and target-function options without depending on their order.
{ // Begin the parse commandline function.
    if (is_array($var_a17d42c1_argv_arr) === FALSE) { // Check is_array(argv) is false.
        return array('application_options' => array(), 'application_option_prefixes' => array(), 'function_options' => array(), 'function_option_prefixes' => array(), 'help' => FALSE, 'errors' => array('The command-line argument collection must be an array.')); // Return the collected result fields to the caller.
    } else { // Handle the alternative case.
        $var_a17d42c1_errors_arr = array(); // Initialize the errors collection.
    } // End the current block.

    if (is_bool($var_a17d42c1_allow_function_options_boo) === FALSE) { // Check is_bool(allow function options) is false.
        $var_a17d42c1_errors_arr[] = 'The function-option mode setting must be a boolean.'; // Append the error message to errors.
        $var_a17d42c1_allow_function_options_boo = TRUE; // Set allow function options to TRUE.
    } // End the current block.

    $var_a17d42c1_application_options_arr = array(); // Initialize the application options collection.
    $var_a17d42c1_application_option_prefixes_arr = array(); // Initialize the application option prefixes collection.
    $var_a17d42c1_function_options_arr = array(); // Initialize the function options collection.
    $var_a17d42c1_function_option_prefixes_arr = array(); // Initialize the function option prefixes collection.
    $var_a17d42c1_help_boo = FALSE; // Set help to FALSE.
    $var_a17d42c1_known_application_options_arr = array('source_file', 'display_output', 'display_errors'); // Set known application options using array('source_file', 'display_output', 'display_errors').
    $var_a17d42c1_count_num = count($var_a17d42c1_argv_arr); // Count the entries in the source collection and store the total.
    $var_a17d42c1_option_pattern_str = '/^(--|\+\+|-|\+)([a-z][a-z0-9_]*)$/'; // Set option pattern using '/^(--|\+\+|-|\+)([a-z][a-z0-9_]*)$/'.

    for ($var_a17d42c1_index_num = 1; $var_a17d42c1_index_num < $var_a17d42c1_count_num; $var_a17d42c1_index_num++) { // Iterate over the indexed entries using the stated bounds.
        $var_a17d42c1_token_str = (string) $var_a17d42c1_argv_arr[$var_a17d42c1_index_num]; // Set token using (string) argv[index].

        if (in_array($var_a17d42c1_token_str, array('-help', '+help', '++help', '--help'), TRUE) === TRUE) { // Reserve help under all four prefixes before separating application and target options.
            $var_a17d42c1_help_boo = TRUE; // Set help to TRUE.
            continue; // Proceed to the next iteration without processing the current entry further.
        } // End the current block.

        if (preg_match($var_a17d42c1_option_pattern_str, $var_a17d42c1_token_str, $var_a17d42c1_matches_arr) !== 1) { // Check preg_match(option pattern, token, matches) !== 1.
            $var_a17d42c1_errors_arr[] = 'Unexpected command-line token: ' . $var_a17d42c1_token_str; // Append the error message to errors.
            continue; // Proceed to the next iteration without processing the current entry further.
        } // End the current block.

        $var_a17d42c1_prefix_str = $var_a17d42c1_matches_arr[1]; // Set prefix using matches[1].
        $var_a17d42c1_option_name_str = $var_a17d42c1_matches_arr[2]; // Set option name using matches[2].
        $var_a17d42c1_application_option_boo = $var_a17d42c1_prefix_str === '-' || $var_a17d42c1_prefix_str === '+'; // Set application option using prefix === '-' || prefix === '+'.
        $var_a17d42c1_next_index_num = $var_a17d42c1_index_num + 1; // Set next index using index + 1.
        $var_a17d42c1_has_value_boo = FALSE; // Set has value to FALSE.
        $var_a17d42c1_next_token_str = ''; // Set next token to ''.

        if ($var_a17d42c1_next_index_num < $var_a17d42c1_count_num) { // Check next index < count.
            $var_a17d42c1_next_token_str = (string) $var_a17d42c1_argv_arr[$var_a17d42c1_next_index_num]; // Set next token using (string) argv[next index].
            if (preg_match($var_a17d42c1_option_pattern_str, $var_a17d42c1_next_token_str) !== 1) { // A following option, including any help alias, cannot be consumed as a value.
                $var_a17d42c1_has_value_boo = TRUE; // Set has value to TRUE.
            } // End the current block.
        } // End the current block.

        if ($var_a17d42c1_has_value_boo === FALSE) { // Check has value is false.
            continue; // Proceed to the next iteration without processing the current entry further.
        } // End the current block.

        if ($var_a17d42c1_application_option_boo === TRUE) { // Check application option is true.
            if (in_array($var_a17d42c1_option_name_str, $var_a17d42c1_known_application_options_arr, TRUE) === FALSE) { // Check in_array(option name, known application options, TRUE) is false.
                $var_a17d42c1_errors_arr[] = 'Unknown Commandline Interface application option: ' . $var_a17d42c1_prefix_str . $var_a17d42c1_option_name_str; // Append the error message to errors.
                if ($var_a17d42c1_has_value_boo === TRUE) { // Check has value is true.
                    $var_a17d42c1_index_num++; // Advance the index.
                } // End the current block.
                continue; // Proceed to the next iteration without processing the current entry further.
            } // End the current block.
        } else { // Handle the alternative case.
            if ($var_a17d42c1_allow_function_options_boo === FALSE) { // Check allow function options is false.
                $var_a17d42c1_errors_arr[] = 'Interactive mode does not accept target-function options: ' . $var_a17d42c1_prefix_str . $var_a17d42c1_option_name_str; // Append the error message to errors.
                if ($var_a17d42c1_has_value_boo === TRUE) { // Check has value is true.
                    $var_a17d42c1_index_num++; // Advance the index.
                } // End the current block.
                continue; // Proceed to the next iteration without processing the current entry further.
            } // End the current block.
        } // End the current block.

        $var_a17d42c1_value_uns = $var_a17d42c1_next_token_str; // Copy next token into value.
        if ($var_a17d42c1_prefix_str === '+' || $var_a17d42c1_prefix_str === '++') { // Check prefix === '+' || prefix === '++'.
            if ($var_a17d42c1_next_token_str === 'true' || $var_a17d42c1_next_token_str === 'TRUE' || $var_a17d42c1_next_token_str === 't') { // Check next token === 'true' || next token === 'TRUE' || next token === 't'.
                $var_a17d42c1_value_uns = TRUE; // Set value to TRUE.
            } elseif ($var_a17d42c1_next_token_str === 'false' || $var_a17d42c1_next_token_str === 'FALSE' || $var_a17d42c1_next_token_str === 'f') { // Check next token === 'false' || next token === 'FALSE' || next token === 'f'.
                $var_a17d42c1_value_uns = FALSE; // Set value to FALSE.
            } elseif ($var_a17d42c1_next_token_str === 'null' || $var_a17d42c1_next_token_str === 'NULL' || $var_a17d42c1_next_token_str === 'n') { // Check next token === 'null' || next token === 'NULL' || next token === 'n'.
                $var_a17d42c1_value_uns = NULL; // Set value to NULL.
            } elseif (preg_match('/^[+-]?\d+$/', $var_a17d42c1_next_token_str) === 1) { // Check preg_match('/^[+-]?\d+$/', next token) === 1.
                $var_a17d42c1_negative_boo = str_starts_with($var_a17d42c1_next_token_str, '-'); // Set negative using str_starts_with(next token, '-').
                $var_a17d42c1_digits_str = ltrim($var_a17d42c1_next_token_str, '+-'); // Trim the specified characters from the source value into digits.
                $var_a17d42c1_digits_str = ltrim($var_a17d42c1_digits_str, '0'); // Trim the specified characters from the source value into digits.
                if ($var_a17d42c1_digits_str === '') { // Check digits === ''.
                    $var_a17d42c1_digits_str = '0'; // Set digits using '0'.
                } // End the current block.
                if ($var_a17d42c1_negative_boo === TRUE) { // Check negative is true.
                    $var_a17d42c1_limit_str = substr((string) PHP_INT_MIN, 1); // Extract the specified substring into limit.
                } else { // Handle the alternative case.
                    $var_a17d42c1_limit_str = (string) PHP_INT_MAX; // Set limit using (string) PHP_INT_MAX.
                } // End the current block.
                $var_a17d42c1_in_range_boo = strlen($var_a17d42c1_digits_str) < strlen($var_a17d42c1_limit_str) || (strlen($var_a17d42c1_digits_str) === strlen($var_a17d42c1_limit_str) && strcmp($var_a17d42c1_digits_str, $var_a17d42c1_limit_str) <= 0); // Set in range using strlen(digits) < strlen(limit) || (strlen(digits) === strlen(limit) && strcmp(digits, limit) <= 0).
                if ($var_a17d42c1_in_range_boo === TRUE) { // Check in range is true.
                    $var_a17d42c1_value_uns = (int) $var_a17d42c1_next_token_str; // Set value using (int) next token.
                } // End the current block.
            } // End the current block.
        } // End the current block.

        if ($var_a17d42c1_application_option_boo === TRUE) { // Check application option is true.
            $var_a17d42c1_application_options_arr[$var_a17d42c1_option_name_str] = $var_a17d42c1_value_uns; // Copy value into application options.
            $var_a17d42c1_application_option_prefixes_arr[$var_a17d42c1_option_name_str] = $var_a17d42c1_prefix_str; // Copy prefix into application option prefixes.
        } else { // Handle the alternative case.
            $var_a17d42c1_function_options_arr[$var_a17d42c1_option_name_str] = $var_a17d42c1_value_uns; // Copy value into function options.
            $var_a17d42c1_function_option_prefixes_arr[$var_a17d42c1_option_name_str] = $var_a17d42c1_prefix_str; // Copy prefix into function option prefixes.
        } // End the current block.

        $var_a17d42c1_index_num++; // Advance the index.
    } // End the current block.

    return array( // Return the collected result fields to the caller.
        'application_options' => $var_a17d42c1_application_options_arr, // Include the application options field in the return array.
        'application_option_prefixes' => $var_a17d42c1_application_option_prefixes_arr, // Include the application option prefixes field in the return array.
        'function_options' => $var_a17d42c1_function_options_arr, // Include the function options field in the return array.
        'function_option_prefixes' => $var_a17d42c1_function_option_prefixes_arr, // Include the function option prefixes field in the return array.
        'help' => $var_a17d42c1_help_boo, // Include the help field in the return array.
        'errors' => $var_a17d42c1_errors_arr, // Include the errors field in the return array.
    ); // Finish the return array.
} // End the current block.
