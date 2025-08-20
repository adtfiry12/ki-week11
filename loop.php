<?php

// for loop 
for ($counter = 1; $counter <= 10; $counter ++){
    echo "halo ini counter ke $counter <br>";
}

// while loop 

$perulangan = 1;
while ($hasil <= 10){
    echo "ini perulangan ke $perulangan <br>";
    $perulangan ++;
}

// alternatif while loop

$lain = 1;
while ($lain <= 10 ) :
    echo "halo ini perulangan ke $lain <br>";
    $lain ++;
endwhile;

// do while 

$do = 1;
do {
    echo "ini perulangan ke $do";
    $do ++;
} while ($do <= 10);
