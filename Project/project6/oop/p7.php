<?php
//decleare associative array
$studentDetails=array(
    "name"=>"Bishal",
    "age"=>19,
    "city"=>"Jamui",
    "department"=>"CSE",
    "roll"=>23
);
//a.display initail array
print_r($studentDetails);
echo "<br>";

//add two new key-value pairs
$studentDetails["Email"]="bishalkumar797075@gmail.com";
$studentDetails["phone"]="7970751360";
echo "after adding Email and phone:<br>";
print_r($studentDetails);
//remove city key
unset($studentDetails["city"]);
echo "<br>after removing city: <br>";
print_r($studentDetails);
//modify existing value (age 23)
$studentDetails["age"]=23;
echo "<br>after modify age<br>";
print_r($studentDetails);
//search for key (department)
echo "<br>department value:<br>";
if(array_key_exists("department",$studentDetails)){
    echo $studentDetails["department"];
}
//display all values
echo "<br>f.all keys:<br>";
print_r(array_keys($studentDetails));

//display all values
echo "<br>g.All values<br>";
print_r(array_values($studentDetails));