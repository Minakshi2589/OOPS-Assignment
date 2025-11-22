<?php
// Input a number N and rotate its digits one by one (cyclically) and print all rotations. 
// For example: 
// N = 1234 → Output: 2341, 3412, 4123, 1234

 



function rotateNumber($num) {
    // Count digits
    $count = 0;
    $temp = $num;

    while ($temp > 0) {
        $temp = floor($temp / 10);
        $count++;
    }

    $rotations = [];
    $power = pow(10, $count - 1);  // Example: 1234 → 1000

    // Rotate digits one by one
    for ($i = 0; $i < $count; $i++) {

        // Take first digit
        $first = floor($num / $power);

        // Remove first digit and add it to the end
        $num = ($num % $power) * 10 + $first;

        $rotations[] = $num;
    }

    return $rotations;
}


 

$N = (int)readline("Enter a number: ");

$result = rotateNumber($N);

echo "Rotations:\n";
foreach ($result as $r) {
    echo $r . "\n";
}

?>
