<?php
$strings = ["Bangladesh", "Laravel", "PHP", "Assignment"];


function countConsonants($string) {
    $string = strtolower($string);
    $consonants = "bcdfghjklmnpqrstvwxyz";
    $count = 0;

    for ($i = 0; $i < strlen($string); $i++) {
        $char = $string[$i];
        if (ctype_alpha($char) && strpos($consonants, $char) !== false) {
            $count++;
        }
    }

    return $count;
}

foreach ($strings as $string) {
    $consonantCount = countConsonants($string);
    $uppercaseString = strtoupper($string);
    echo "Original String: $string, Consonant Count: $consonantCount, Uppercase String: $uppercaseString\n";
}
