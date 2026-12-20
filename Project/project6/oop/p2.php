<?php
class MyClass{
    public $name;
    public $age;

    function __construct($name,$age){
        $this->name=$name;
        $this->age=$age;
    }
    function display(){
        echo "Name:".$this->name."<br>";
        echo "Age:".$this->age."<br>";
    }

}
$obj=new MyClass("Bishal",19);
$obj->display();

?>