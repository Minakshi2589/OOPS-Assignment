<?php
// Rearrange the sorted array in an alternate high-low pattern. 
// Example: 
// Input: [1,2,3,4,5,6,7] 
// Output: [7,1,6,2,5,3,4]

 

$arr = [1,2,3,4,5,6,7];
$n = count($arr);

 
$result = [];

 
$left = 0;
$right = $n - 1;

 
while ($left <= $right) {
     
    if ($left <= $right) {
        $result[] = $arr[$right];
        $right--;
    }

  
    if ($left <= $right) {
        $result[] = $arr[$left];
        $left++;
    }
}

 
echo "Output: [";
for ($i = 0; $i < count($result); $i++) {
    echo $result[$i];
    if ($i < count($result) - 1) echo ", ";
}
echo "]";

?>







?>