<?php
/**
 * Project Name: Array Function Exploration
 * Project Description: This activity explores and demonstrates various PHP array functions by creating a set of 
 * utility functions for array manipulation.
 */

// 1. Create example arrays to test the utility functions
$arrayA = [1, 2, 3, 4, 5, 6, 6, 'apple', 'banana', 'cherry', 'apple', true, 1.5];
$arrayB = [4, 5, 6, 7, 8, 9, 'banana', 'grape', 'cherry', 'grape', false, 2.5];
$mixedArray = [1, 'hello', 2, 3.14, 'world', true, [1, 2], 5, 'test'];

// 2. Implement the utility functions

/**
 * Finds the common elements between two arrays.
 * Uses the array_intersect() function.
 * @param array $array1 The first input array.
 * @param array $array2 The second input array.
 * @return array An array containing the common elements.
 */
function findCommonElements($array1, $array2) {
  // array_intersect() returns an array containing all values of array1 that are present in all the other arrays.
  echo "\nFind Common Elements\n";
  return array_intersect($array1, $array2);
}

/**
 * Removes duplicate values from an array.
 * Uses the array_unique() function.
 * @param array $array The input array.
 * @return array An array with unique values.
 */
function removeDuplicates($array) {
  // array_unique() takes an array and returns a new array with duplicate values removed.
  echo "Remove Duplicates:\n";    
  return array_unique($array);
}

/**
 * Filters an array to return only elements of a specified type 
 * Uses the array_filter() function.
 * @param array $array The input array.
 * @param string $type The type of element to filter.
 */
function filterByType($array, $type) {
  $typeNames = ["boolean", "integer", "double", "string", "array", "object", "resource", "NULL", "unknown type"];
  if (in_array($type, $typeNames) === false) {
    echo "Filter by type:\nError: Please use either, 'boolean', 'integer', 'double', 'string', 'array', 'object', 'resource', 'NULL', 'unknown type' for the second parameter.\n";
    return;
  }
  echo "Filter by type:\n";
  print_r(
    array_filter($array, function($a) use ($type) {
      return(gettype($a) == $type);
    })
  );
}

/**
 * Sorts an array in ascending or descending order based on the $order parameter ('asc' or 'desc').
 * Uses the usort() function.
 * @param array $array The input array.
 * @param string $order The property set the order by.
 */
function customSort($array, $order) {
  if (strtolower($order) !== "asc" && strtolower($order) !== "desc") {
    echo "Custom Sort (Order Error):\n";
    echo "Error: Please use ('asc' or 'desc') for the second parameter.\n";
    return;
  }
  echo "Custom Sort ". strtoupper($order) . ":\n";
  usort($array, function($a, $b) use ($order) {

    if (!isset($a) || !isset($b)) {
      return 0; // Handle cases where the key doesn't exist.
    }

    if (strtolower($order) === "asc" || $order === "") {
      // For string comparisons
      if (is_string($a)) return strcmp($a, $b);
      // For numeric comparisons
      if ($a == $b) return 0;
      return ($a < $b) ? -1 : 1;
    }
    if (strtolower($order) === "desc") {
      if (is_string($a)) return strcmp($b, $a);
      if ($a == $b) return 0;
      return ($a > $b) ? -1 : 1;
    }
  });
  foreach ($array as $key => $value) {
  echo "[" . $key . "] => " . $value;
  echo "\n";  }
}

/**
 * Converts an array to a string with elements separated by the specified separator.
 * Uses the implode() function.
 * @param array $array The input array.
 * @param string $separator The separator string between each element.
 */
function arrayToString($array, $separator) {
  echo "Array to string:\n";
  echo implode($separator, $array);
  echo "\n";
}

# --- 3. Demonstrate Function Usage: ---

// Display the results of common elements between two input arrays.
$commonElements = findCommonElements($arrayA, $arrayB);
print_r($commonElements);
echo "\n";

// Display the unqiue results in the array order.
print_r(removeDuplicates($arrayA));
echo "\n";

// Display the filtered results by integer.
filterByType($mixedArray, "integer");
echo "\n";

// Display the filtered results by string.
filterByType($mixedArray, "string");
echo "\n";

// Display the filtered results by boolean.
filterByType($mixedArray, "boolean");
echo "\n";

// Display error handling for filtering.
filterByType($mixedArray, "notAType");
echo "\n";

// Display the results in ascending order.
$customSortAsc = customSort($arrayA, "asc");
print_r($customSortAsc);
echo "\n";

// Display the results in descending order.
$customSortDesc = customSort($arrayA, "desc");
print_r($customSortDesc);
echo "\n";

// Display error handling for custom sorting results.
$customSortErr = customSort($arrayA, "descending");
print_r($customSortErr);
echo "\n";

// Display a string from the elements of the array with a space separator " ".
arrayToString($arrayA, " ");
echo "\n";

// Display a string from the elements of the array with a new line escape chatacter separator "\n".
arrayToString($arrayA, "\n");
echo "\n";
?>