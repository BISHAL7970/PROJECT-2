<?php
function calculate($a,$b,$op="Add"){
    if($op=="Add"){
     return $a+$b;
    }
    else if($op=="Sub"){
        return $a=$b;
    }
    else if($op=="Mul"){
        return $a*$b;
    }
    else if($op=="Div"){
        if($b!=0){
            return $a/$b;
        }
        else{
            echo "a is not divisible by zero";
        }
    }
}
echo "Addition:".calculate(10,5,"Add")."<br>";
echo "Substraction:".calculate(10,5,"Sub")."<br>";
echo "Multiplication:".calculate(10,5,"Mul")."<br>";
echo "Division:".calculate(10,5,"Div");
?>