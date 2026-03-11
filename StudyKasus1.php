<?php

$N = 18; // modal uang Pak Dengklek

$jawaban = 0;
$maxFaktor = 0;

for($p = 2; $p <= $N; $p++){

    // cek apakah p bilangan prima
    $prima = true;

    for($i = 2; $i < $p; $i++){
        if($p % $i == 0){
            $prima = false;
        }
    }

    // jika prima dan membagi N
    if($prima && $N % $p == 0){

        $totalTelur = $N * $p;

        // menghitung jumlah faktor
        $faktor = 0;

        for($i = 1; $i <= $totalTelur; $i++){
            if($totalTelur % $i == 0){
                $faktor++;
            }
        }

        if($faktor > $maxFaktor){
            $maxFaktor = $faktor;
            $jawaban = $p;
        }
    }
}

echo "Modal uang: $N <br>";
echo "Tipe telur terbaik: $jawaban";

?>