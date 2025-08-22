# Activity 10.3: Array Function Exploration

**Project Description:**

This activity will help students explore and understand various PHP array functions by creating a set of utility functions for array manipulation.

**Instructions:**

1. Create a PHP file named `array_utils.php`.

2. Implement the following utility functions:

    a. `findCommonElements($array1, $array2)` : Returns an array of common elements between two input arrays.
    b. `removeDuplicates($array)` : Removes duplicate values from an array and returns the result.
    c. `filterByType($array, $type)` : Filters an array to return only elements of a specified type (e.g., 'string', 'integer', 'array') .
    d. `customSort($array, $order)` : Sorts an array in ascending or descending order based on the $order parameter ('asc' or 'desc').
    e. `arrayToString($array, $separator)` : Converts an array to a string with elements separated by the specified separator.

3. For each function, use appropriate PHP array functions like `array_intersect()` , `array_unique()` , `array_filter()` , usort() , and `implode()` .

4. Create example arrays to test each of your utility functions.

5. Display the results of each function call using `print_r()` or `var_dump()` .

6. Add comments to explain how each function works and which PHP array functions are being used.
