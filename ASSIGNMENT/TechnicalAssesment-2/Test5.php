<?php
//  write a program to find all numbers between 1 and 10,000 that are both prime and palindrome.

 
 
function isPrime(int $num): bool
{
    if ($num <= 1) {
        return false;
    }
    for ($i = 2; $i * $i <= $num; $i++) {
        if ($num % $i === 0) {
            return false;
        }
    }
    return true;
}

 
function isPalindrome(int $num): bool
{
    $originalNum = $num;
    $reversedNum = 0;
    while ($num > 0) {
        $digit = $num % 10;
        $reversedNum = $reversedNum * 10 + $digit;
        $num = (int)($num / 10);
    }
    return $originalNum === $reversedNum;
}

echo "Prime and Palindromic numbers between 1 and 10,000:\n";

for ($i = 1; $i <= 10000; $i++) {
    if (isPrime($i) && isPalindrome($i)) {
        echo $i . "\n";
    }
}

?>












?>