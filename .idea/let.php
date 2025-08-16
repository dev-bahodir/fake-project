<?php

/**
 * @param String $s
 * @return String
 */
function longestPalindrome($s) {
    $n = strlen($s);

    if ($n == 0) {
        return "";
    }

    $start = 0;
    $max = 1;

    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j <= 1; $j++) {
            $low = $i;
            $high = $i + $j;

            while ($low >= 0 && $high < $n && $s[$low] == $s[$high]) {
                $curr = $high - $low + 1;
                if ($curr > $max) {
                    $start = $low;
                    $max = $curr;
                }
                $low--;
                $high++;
            }
        }
    }

    return substr($s, $start, $max);
}

echo longestPalindrome("abc");


