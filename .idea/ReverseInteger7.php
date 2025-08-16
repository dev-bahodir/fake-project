<?php
function reverse($x)
{
    $y = 0;
    $isNegative = $x < 0; // manfiyligini oldindan saqlab qolamiz
    $x = abs($x); // manfiy bo‘lsa ham, musbatga o‘tkazamiz

    if (pow(-2, 31) <= $x && $x <= pow(2, 31) - 1) {
        $b = 0;
        while ($x > 0) {
            $b = $b * 10 + $x % 10;
            $x = intdiv($x, 10);
        }

        // teskari raqam 32-bit oraliqda bo‘lishini tekshiramiz
        if ($b > pow(2, 31) - 1) return 0;

        $y = $isNegative ? -$b : $b;
    }

    return $y;
}

echo reverse(-1090);
