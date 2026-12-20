<?php
//function definition
function generateBill($customerName,$items,$discount=0){
//calculate total amount
$totalAmount=array_sum($items);
//calculate discount amount
$discountAmount=($totalAmount*$discount)/100;
//final payable amount
$finalAmount=$totalAmount-$discountAmount;
//display bill details
echo "<h1>customer Bill</h1>";
echo "customer Name:".$customerName."<br>";
echo "total amount:".$totalAmount."₹<br>";
echo "discount:".$discountAmount."₹<br>";
echo "final payable amount:".$finalAmount."₹<br>";

}
$items1=array(500,1200,800);
generateBill("Bishal Kumar",$items1,10);
$items2=array(300,700,400);
generateBill("Sachin Kumar",$items2);

?>
