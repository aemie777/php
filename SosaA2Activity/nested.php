<?php
$score = 85;
$attendance = 75;

if($score >=80){
    if ($attendance >=85) {
        echo "Passed with Honors";
    } else {
        echo "Passed but needs to improve attendance";
    }
}else{
    echo "Failed";
}
?>