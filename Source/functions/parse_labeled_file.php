<?php
// Description: Reads Ritchey Configuration File Format v2 or Ritchey Content File Format v2 label/value data.
declare(strict_types=1); // Enable strict PHP type checking for this file.

function fun_91bd2c54_parse_labeled_file($var_91bd2c54_file_str) // Reads Ritchey Configuration File Format v2 or Ritchey Content File Format v2 label/value data.
{ // Begin the parse labeled file function.
    if (is_string($var_91bd2c54_file_str) === FALSE || trim($var_91bd2c54_file_str) === '') { // Check is_string(file) is false || trim(file) === ''.
        return array('success' => FALSE, 'entries' => array(), 'errors' => array('The labeled-file path must be a non-empty string.')); // Return a failure result with the associated error information.
    } // End the current block.
    if (is_file($var_91bd2c54_file_str) === FALSE || is_readable($var_91bd2c54_file_str) === FALSE) { // Check is_file(file) is false || is_readable(file) is false.
        return array('success' => FALSE, 'entries' => array(), 'errors' => array('Could not read file: ' . $var_91bd2c54_file_str)); // Return a failure result with the associated error information.
    } // End the current block.

    $var_91bd2c54_content_uns = file_get_contents($var_91bd2c54_file_str); // Read the file contents into content.
    if ($var_91bd2c54_content_uns === FALSE) { // Check content is false.
        return array('success' => FALSE, 'entries' => array(), 'errors' => array('Could not read file: ' . $var_91bd2c54_file_str)); // Return a failure result with the associated error information.
    } // End the current block.

    $var_91bd2c54_lines_arr = preg_split('/\R/', $var_91bd2c54_content_uns); // Split the file contents into individual lines.
    if ($var_91bd2c54_lines_arr === FALSE) { // Check lines is false.
        return array('success' => FALSE, 'entries' => array(), 'errors' => array('Could not split file into lines: ' . $var_91bd2c54_file_str)); // Return a failure result with the associated error information.
    } // End the current block.

    $var_91bd2c54_entries_arr = array(); // Initialize the entries collection.
    $var_91bd2c54_markers_arr = array(); // Track explicit delimiter IDs used in this file.
    $var_91bd2c54_errors_arr = array(); // Initialize the errors collection.
    $var_91bd2c54_line_count_num = count($var_91bd2c54_lines_arr); // Count the entries in the source collection and store the total.

    for ($var_91bd2c54_index_num = 0; $var_91bd2c54_index_num < $var_91bd2c54_line_count_num; $var_91bd2c54_index_num++) { // Iterate over the indexed entries using the stated bounds.
        $var_91bd2c54_line_str = (string) $var_91bd2c54_lines_arr[$var_91bd2c54_index_num]; // Set line using (string) lines[index].
        if (trim($var_91bd2c54_line_str) === '') { // Check trim(line) === ''.
            continue; // Proceed to the next iteration without processing the current entry further.
        } // End the current block.
        if (preg_match('/^([A-Za-z0-9][A-Za-z0-9 _-]*):(.*)$/', $var_91bd2c54_line_str, $var_91bd2c54_matches_arr) !== 1) { // Check preg_match('/^([A-Za-z0-9][A-Za-z0-9 _-]*):(.*)$/', line, matches) !== 1.
            $var_91bd2c54_errors_arr[] = 'Invalid labeled entry on line ' . ($var_91bd2c54_index_num + 1) . '.'; // Append the error message to errors.
            continue; // Proceed to the next iteration without processing the current entry further.
        } // End the current block.

        $var_91bd2c54_label_str = trim($var_91bd2c54_matches_arr[1]); // Trim the specified characters from the source value into label.
        if (array_key_exists($var_91bd2c54_label_str, $var_91bd2c54_entries_arr) === TRUE) { // Prevent ambiguous duplicate labels.
            $var_91bd2c54_errors_arr[] = 'Duplicate entry: ' . $var_91bd2c54_label_str; // Record the duplicate label.
        } // End the duplicate label check.
        $var_91bd2c54_remainder_str = $var_91bd2c54_matches_arr[2]; // Set remainder using matches[2].
        if ($var_91bd2c54_remainder_str !== '') { // Check remainder !== ''.
            if (str_starts_with($var_91bd2c54_remainder_str, ' ') === FALSE) { // Check str_starts_with(remainder, ' ') is false.
                $var_91bd2c54_errors_arr[] = 'Single-line value for ' . $var_91bd2c54_label_str . ' must begin with one space.'; // Append the error message to errors.
                continue; // Proceed to the next iteration without processing the current entry further.
            } // End the current block.
            $var_91bd2c54_entries_arr[$var_91bd2c54_label_str] = substr($var_91bd2c54_remainder_str, 1); // Extract the specified substring into entries.
            continue; // Proceed to the next iteration without processing the current entry further.
        } // End the current block.

        $var_91bd2c54_marker_index_num = $var_91bd2c54_index_num + 1; // Set marker index using index + 1.
        if ($var_91bd2c54_marker_index_num >= $var_91bd2c54_line_count_num) { // Check marker index >= line count.
            $var_91bd2c54_errors_arr[] = 'Missing or invalid multiline opening marker for ' . $var_91bd2c54_label_str . '.'; // Append the error message to errors.
            continue; // Proceed to the next iteration without processing the current entry further.
        } // End the current block.
        $var_91bd2c54_marker_str = (string) $var_91bd2c54_lines_arr[$var_91bd2c54_marker_index_num]; // Set marker using (string) lines[marker index].
        if (preg_match('/^"(?:&[a-z0-9]+)?$/', $var_91bd2c54_marker_str) !== 1) { // Check preg_match('/^"(?:&[a-z0-9]+)?$/', marker) !== 1.
            $var_91bd2c54_errors_arr[] = 'Missing or invalid multiline opening marker for ' . $var_91bd2c54_label_str . '.'; // Append the error message to errors.
            continue; // Proceed to the next iteration without processing the current entry further.
        } // End the current block.

        if ($var_91bd2c54_marker_str !== '"') { // Check whether the opening delimiter uses an explicit ID.
            if (in_array($var_91bd2c54_marker_str, $var_91bd2c54_markers_arr, TRUE) === TRUE) { // Reject reuse of an ID within the same file.
                $var_91bd2c54_errors_arr[] = 'Repeated multiline delimiter ID: ' . $var_91bd2c54_marker_str; // Record the reused ID.
            } // End the duplicate ID check.
            $var_91bd2c54_markers_arr[] = $var_91bd2c54_marker_str; // Remember the explicit ID for later entries.
        } // End the explicit ID handling.
        $var_91bd2c54_value_lines_arr = array(); // Initialize the value lines collection.
        $var_91bd2c54_found_close_boo = FALSE; // Set found close to FALSE.
        for ($var_91bd2c54_value_index_num = $var_91bd2c54_marker_index_num + 1; $var_91bd2c54_value_index_num < $var_91bd2c54_line_count_num; $var_91bd2c54_value_index_num++) { // Iterate over the indexed entries using the stated bounds.
            $var_91bd2c54_value_line_str = (string) $var_91bd2c54_lines_arr[$var_91bd2c54_value_index_num]; // Set value line using (string) lines[value index].
            if ($var_91bd2c54_value_line_str === $var_91bd2c54_marker_str) { // Check value line === marker.
                $var_91bd2c54_found_close_boo = TRUE; // Set found close to TRUE.
                $var_91bd2c54_index_num = $var_91bd2c54_value_index_num; // Copy value index into index.
                break; // Stop the current loop.
            } // End the current block.
            $var_91bd2c54_value_lines_arr[] = $var_91bd2c54_value_line_str; // Append the next value to value lines.
        } // End the current block.
        if ($var_91bd2c54_found_close_boo === FALSE) { // Check found close is false.
            $var_91bd2c54_errors_arr[] = 'Multi-line value for ' . $var_91bd2c54_label_str . ' does not have a matching closing marker.'; // Append the error message to errors.
            break; // Stop the current loop.
        } // End the current block.
        $var_91bd2c54_entries_arr[$var_91bd2c54_label_str] = implode(PHP_EOL, $var_91bd2c54_value_lines_arr); // Set entries at the indicated key using implode(PHP_EOL, value lines).
    } // End the current block.

    foreach (array('Name', 'Content') as $var_91bd2c54_required_label_str) { // Iterate over array('Name', 'Content').
        if (array_key_exists($var_91bd2c54_required_label_str, $var_91bd2c54_entries_arr) === FALSE) { // Check array_key_exists(required label, entries) is false.
            $var_91bd2c54_errors_arr[] = 'Required entry is missing: ' . $var_91bd2c54_required_label_str; // Append the error message to errors.
        } // End the current block.
    } // End the current block.

    return array('success' => count($var_91bd2c54_errors_arr) === 0, 'entries' => $var_91bd2c54_entries_arr, 'errors' => $var_91bd2c54_errors_arr); // Return the collected result fields to the caller.
} // End the current block.
