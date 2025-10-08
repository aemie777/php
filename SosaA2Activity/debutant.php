<?php
$age = 18;
$gender = "female";

if($gender == "female"){
    if ($age == 18 && $gender == "female") {
        echo "You are a female debutant.";
    } elseif ($age != 18 && $gender == "female"){
        echo "You are not a female debutant.";
    }else{
        echo "Invalid.";
    }
}elseif($gender == "male"){
    if ($age == 21 && $gender == "male") {
        echo "You are a male debutant.";
    } elseif($age != 21 && $gender == "male") {
        echo "You are not a male debutant.";
    }else{
        echo "Invalid";
    }
}
?>