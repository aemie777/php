<?php
$p1 = 150;
$q1 = 5;
$p2 = 250;
$q2 = 5;
$p3 = 200;
$q3 = 5;

$t1 = $p1 * $q1;
$t2 = $p2 * $q2;
$t3 = $p3 * $q3;
$total = $t1 + $t2 + $t3;

$amount = 5000;

$d1 = 20;
$d2 = 10;
$d3 = 5;

$td1 = $total - $d1;
$td2 = $total - $d2;
$td3 = $total - $d3;

echo "Product Price: $p1, $p2, $p3";
echo "<br> Product Quantity: $p1, $p2, $p3";


if($total >= 3000 && $total == 4000){
    echo "Total Discount: ($d1%) ".$td1;
    echo "<br> Amount Paid: P$amount";
    echo "<br> Change: P".$amount - $td1;  
}elseif($total >= 1999 && $total == 2999){
    echo "Total Discount: ($d2%) ".$td2;
    echo "<br> Amount Paid: P$amount";
    echo "<br> Change: P".$amount - $td2;  
}elseif($total >= 1000 && $total == 1998){
    echo "Total Discount: ($d3%) ".$td3;
    echo "<br> Amount Paid: P$amount";
    echo "<br> Change: P".$amount - $td3;
}else{
    echo "Total Discount: No discount";
    echo "<br> Amount Paid: P$amount";
    echo "<br> Change: P".$amount - $total;
}
?>