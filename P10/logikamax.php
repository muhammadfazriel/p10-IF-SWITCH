<?php
$bil1 = 6;
$bil2 = 9;
$bil3 = 10;

// Langkah 1: Membandingkan $bil1 dan $bil2
if ($bil1 > $bil2) {
    $max = $bil1;
} else {
    $max = $bil2;
}

// Langkah 2: Membandingkan $max (yang sekarang adalah nilai terbesar antara $bil1 dan $bil2) dengan $bil3
if ($max > $bil3) {
    $maxSemua = $max;
} else {
    $maxSemua = $bil3;
}

echo "Nilai terbesar dari ketiga bilangan adalah " . $maxSemua;
?>