<?php
class Person{
    public $name;
    public $age;

    function __construct($name,$age){
        $this->name=$name;
        $this->age=$age;

    }
}
class Teacher extends Person{
    public $subject;
    function __construct($name,$age,$subject){
        parent::__construct($name,$age);
        $this->subject=$subject;
    }

    function display(){
        echo "Name:".$this->name."<br>";
        echo "Age:".$this->age."<br>";
        echo "subject:".$this->subject."<br>";
    }
}

$teacher =new Teacher("Bishal",19,"CSE");
$teacher->display();

?>