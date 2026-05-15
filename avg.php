<?php

function srednia($a, $b) {
    return ($a + $b) / 2;
}

function srednia_wazona($a, $b, $waga1, $waga2) {
    return (($a * 8) + ($b * 2)) / (8 + 2);
}

echo srednia(4, 6);

?>