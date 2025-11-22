<?php
// Find the longest palindrome substring within a given string. 
// Example: 
// Input: "babad" → Output: "bab" or "aba"



 function longestPalindrome($s) {
    $len = strlen($s);
    $longest = "";

   
    for ($i = 0; $i < $len; $i++) {
        for ($j = $i; $j < $len; $j++) {

           
            $sub = "";
            for ($k = $i; $k <= $j; $k++) {
                $sub .= $s[$k];
            }

             
            $rev = "";
            for ($x = strlen($sub) - 1; $x >= 0; $x--) {
                $rev .= $sub[$x];
            }

            if ($sub == $rev) {  
                if (strlen($sub) > strlen($longest)) {
                    $longest = $sub;
                }
            }
        }
    }

    return $longest;
}

 

$input = readline("Enter a string: ");
echo "Longest Palindrome: " . longestPalindrome($input);

?>










?>