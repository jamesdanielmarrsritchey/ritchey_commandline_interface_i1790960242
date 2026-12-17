<?php
// Description: Converts and validates one option value according to a declared PHP function parameter type, including array list input.
declare(strict_types=1); // Enable strict PHP type checking for this file.

function fun_f73c19be_convert_function_argument($var_f73c19be_raw_value_uns, $var_f73c19be_type_uns, $var_f73c19be_allow_unprefixed_array_list_boo = FALSE) // Converts and validates one option value according to a declared PHP function parameter type, including array list input.
{ // Begin the convert function argument function.
    if (is_string($var_f73c19be_type_uns) === FALSE) { // Check is_string(type) is false.
        return array('success' => FALSE, 'value' => NULL, 'error' => 'The declared parameter type must be a string.'); // Return a failure result with the associated error information.
    } else { // Handle the alternative case.
        $var_f73c19be_type_str = $var_f73c19be_type_uns; // Copy type into type.
    } // End the current block.

    if (is_bool($var_f73c19be_allow_unprefixed_array_list_boo) === FALSE) { // Check is_bool(allow unprefixed array list) is false.
        return array('success' => FALSE, 'value' => NULL, 'error' => 'The unprefixed array-list setting must be a boolean.'); // Return a failure result with the associated error information.
    } // End the current block.

    if ($var_f73c19be_raw_value_uns === NULL) { // Check raw value is null.
        return array('success' => TRUE, 'value' => NULL, 'error' => ''); // Return the successful result and its associated data.
    } // End the current block.

    if ($var_f73c19be_type_str === 'string') { // Check type === 'string'.
        if (is_string($var_f73c19be_raw_value_uns) === TRUE) { // Check is_string(raw value) is true.
            return array('success' => TRUE, 'value' => $var_f73c19be_raw_value_uns, 'error' => ''); // Return the successful result and its associated data.
        } else { // Handle the alternative case.
            return array('success' => FALSE, 'value' => NULL, 'error' => 'Expected a string value. Use the -- prefix when a literal value must remain a string.'); // Return a failure result with the associated error information.
        } // End the current block.
    } elseif ($var_f73c19be_type_str === 'boolean') { // Check type === 'boolean'.
        return fun_e62b0a4d_convert_boolean($var_f73c19be_raw_value_uns); // Return convert boolean(raw value) to the caller.
    } elseif ($var_f73c19be_type_str === 'number') { // Check type === 'number'.
        if (is_int($var_f73c19be_raw_value_uns) === TRUE || is_float($var_f73c19be_raw_value_uns) === TRUE) { // Check is_int(raw value) is true || is_float(raw value) is true.
            return array('success' => TRUE, 'value' => $var_f73c19be_raw_value_uns, 'error' => ''); // Return the successful result and its associated data.
        } elseif (is_string($var_f73c19be_raw_value_uns) === FALSE || is_numeric($var_f73c19be_raw_value_uns) === FALSE) { // Check is_string(raw value) is false || is_numeric(raw value) is false.
            return array('success' => FALSE, 'value' => NULL, 'error' => 'Expected a numeric value.'); // Return a failure result with the associated error information.
        } elseif (preg_match('/^[+-]?\d+$/', $var_f73c19be_raw_value_uns) === 1) { // Check preg_match('/^[+-]?\d+$/', raw value) === 1.
            return array('success' => TRUE, 'value' => (int) $var_f73c19be_raw_value_uns, 'error' => ''); // Return the successful result and its associated data.
        } else { // Handle the alternative case.
            return array('success' => TRUE, 'value' => (float) $var_f73c19be_raw_value_uns, 'error' => ''); // Return the successful result and its associated data.
        } // End the current block.
    } elseif ($var_f73c19be_type_str === 'array') { // Check type === 'array'.
        if (is_array($var_f73c19be_raw_value_uns) === TRUE) { // Check is_array(raw value) is true.
            return array('success' => TRUE, 'value' => $var_f73c19be_raw_value_uns, 'error' => ''); // Return the successful result and its associated data.
        } elseif (is_string($var_f73c19be_raw_value_uns) === FALSE) { // Check is_string(raw value) is false.
            return array('success' => FALSE, 'value' => NULL, 'error' => 'Expected an array value, a supported comma-separated array list, or JSON that decodes to a PHP array.'); // Return a failure result with the associated error information.
        } // End the current block.

        $var_f73c19be_array_prefix_str = 'array: '; // Set array prefix using 'array: '.
        $var_f73c19be_has_array_prefix_boo = str_starts_with($var_f73c19be_raw_value_uns, $var_f73c19be_array_prefix_str); // Set has array prefix using str_starts_with(raw value, array prefix).
        $var_f73c19be_array_list_str = $var_f73c19be_raw_value_uns; // Copy raw value into array list.
        if ($var_f73c19be_has_array_prefix_boo === TRUE) { // Check has array prefix is true.
            $var_f73c19be_array_list_str = substr($var_f73c19be_raw_value_uns, strlen($var_f73c19be_array_prefix_str)); // Extract the specified substring into array list.
            if (str_contains($var_f73c19be_array_list_str, ',') === FALSE) { // Check str_contains(array list, ',') is false.
                return array('success' => FALSE, 'value' => NULL, 'error' => 'An array: list must contain a comma-separated list with at least two values.'); // Return a failure result with the associated error information.
            } // End the current block.
            $var_f73c19be_parsed_arr = str_getcsv($var_f73c19be_array_list_str, ',', '"', '\\'); // Parse the comma-separated input using CSV quoting rules.
            foreach ($var_f73c19be_parsed_arr as $var_f73c19be_index_num => $var_f73c19be_item_uns) { // Iterate over parsed.
                if (is_string($var_f73c19be_item_uns) === TRUE) { // Check is_string(item) is true.
                    $var_f73c19be_parsed_arr[$var_f73c19be_index_num] = trim($var_f73c19be_item_uns); // Trim the specified characters from the source value into parsed.
                } // End the current block.
            } // End the current block.
            return array('success' => TRUE, 'value' => $var_f73c19be_parsed_arr, 'error' => ''); // Return the successful result and its associated data.
        } // End the current block.

        $var_f73c19be_decoded_uns = json_decode($var_f73c19be_raw_value_uns, TRUE); // Decode JSON into PHP values, using associative arrays for objects.
        if (json_last_error() === JSON_ERROR_NONE && is_array($var_f73c19be_decoded_uns) === TRUE) { // Check json_last_error() === JSON_ERROR_NONE && is_array(decoded) is true.
            return array('success' => TRUE, 'value' => $var_f73c19be_decoded_uns, 'error' => ''); // Return the successful result and its associated data.
        } // End the current block.

        if ($var_f73c19be_allow_unprefixed_array_list_boo === TRUE && str_contains($var_f73c19be_array_list_str, ',') === TRUE) { // Check allow unprefixed array list is true && str_contains(array list, ',') is true.
            $var_f73c19be_parsed_arr = str_getcsv($var_f73c19be_array_list_str, ',', '"', '\\'); // Parse the comma-separated input using CSV quoting rules.
            foreach ($var_f73c19be_parsed_arr as $var_f73c19be_index_num => $var_f73c19be_item_uns) { // Iterate over parsed.
                if (is_string($var_f73c19be_item_uns) === TRUE) { // Check is_string(item) is true.
                    $var_f73c19be_parsed_arr[$var_f73c19be_index_num] = trim($var_f73c19be_item_uns); // Trim the specified characters from the source value into parsed.
                } // End the current block.
            } // End the current block.
            return array('success' => TRUE, 'value' => $var_f73c19be_parsed_arr, 'error' => ''); // Return the successful result and its associated data.
        } // End the current block.

        if ($var_f73c19be_allow_unprefixed_array_list_boo === TRUE) { // Check allow unprefixed array list is true.
            return array('success' => FALSE, 'value' => NULL, 'error' => 'Expected a comma-separated list with at least two values, an array: comma-separated list, or JSON that decodes to a PHP array.'); // Return a failure result with the associated error information.
        } else { // Handle the alternative case.
            return array('success' => FALSE, 'value' => NULL, 'error' => 'Expected an array value beginning with array: followed by a comma-separated list, or JSON that decodes to a PHP array.'); // Return a failure result with the associated error information.
        } // End the current block.
    } elseif ($var_f73c19be_type_str === 'file' || $var_f73c19be_type_str === 'folder') { // Check type === 'file' || type === 'folder'.
        if (is_string($var_f73c19be_raw_value_uns) === FALSE) { // Check is_string(raw value) is false.
            return array('success' => FALSE, 'value' => NULL, 'error' => 'Expected a path string. Use the -- prefix when a literal path must remain a string.'); // Return a failure result with the associated error information.
        } elseif (trim($var_f73c19be_raw_value_uns) === '') { // Check trim(raw value) === ''.
            return array('success' => FALSE, 'value' => NULL, 'error' => 'Expected a non-empty path.'); // Return a failure result with the associated error information.
        } else { // Handle the alternative case.
            return array('success' => TRUE, 'value' => $var_f73c19be_raw_value_uns, 'error' => ''); // Return the successful result and its associated data.
        } // End the current block.
    } else { // Handle the alternative case.
        return array('success' => FALSE, 'value' => NULL, 'error' => 'Unsupported declared parameter type: ' . $var_f73c19be_type_str); // Return a failure result with the associated error information.
    } // End the current block.
} // End the current block.
