<?php 

$nilai = "A";
$category = null;

switch ($nilai) {
    case 'A':
        $category = "MEMUASKAN";
        break;

    case 'B':
        $category = "BAGUS";
        break;

    case 'C':
        $category = "CUKUP";
        break;
    default:
        $category = "BURUK";
        break;
}

// alternatif switch case 

$nilai = "A";
$jenis = null;

switch ($nilai):
    case 'A':
        $jenis = "MEMUASKAN";
        break;

    case 'B':
        $jenis = "BAGUS";
        break;

    case 'C':
        $jenis = "CUKUP";
        break;
    default:
        $jenis = "BURUK";
        break;
endswitch;

echo "Nilai: $nilai<br>";
echo "Jenis: $jenis";



?>

