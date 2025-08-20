<?php
function checkNumber($number){
    if( $number == 0){
        throw new Exception("Angka tidak boleh kosong");
    }

    return "Angkanya adalah $number";
}

try{
    echo checkNumber(0);
}catch(Exception $e){
    echo $e->getMessage();
}
?>
