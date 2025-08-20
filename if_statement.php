<?php
$umur = 10;
$category = null;

if ($umur >= 60){
    $category = "tuaaa";
} else if ($umur >= 25){
    $category = "Dewasa";
} else if ($umur >= 12){
    $category = "anak anak";
}

echo $category;