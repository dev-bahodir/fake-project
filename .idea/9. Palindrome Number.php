<?php

function isPalindrome($x) {
    $bool = false;
    if ($x < 0) {
        $bool = false;
    } else {
        $rev = strrev((string)$x);
        $numRev = (integer)$rev;

        if ($numRev == $x)
            $bool = true;
    }
    return $bool;
}