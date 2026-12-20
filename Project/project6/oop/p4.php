<?php
class Car{
    public $make;
    public $model;
    public $milage;
    public $color;
    public $year;
    public $price;

    function __construct($make,$model,$milage,$color,$year,$price){
        $this->make=$make;
        $this->model=$model;
        $this->milage=$milage;
        $this->color=$color;
        $this->year=$year;
        $this->price=$price;
    }
    function display(){
        echo "Make:".$this->make."<br>";
        echo "Model:".$this->model."<br>";
        echo "Milage:".$this->milage."<br>";
        echo "Color:".$this->color."<br>";
        echo "Year:".$this->year."<br>";
        echo "Price:".$this->price."<br>";
    }
    function start(){
        echo $this->model."is starting<br>";
    }
    function stop(){
        echo $this->model."is stopping<br>";
    }
    function update($amount){
        $this->price+=$amount;
        echo "updated price of".$this->model.":".$this->price."<br><br>";
    }
}
echo "Car 1 Details:<br>";
$car1=new Car("Toyota","Fortuner",20,"Black",2020,320000);
$car1->display();
$car1->start();
$car1->stop();
$car1->update(30000);
echo "<br><br>";
echo "Car 2 Details:<br>";
$car2=new Car("Tata","Punch",20,"White",2026,200000);
$car2->display();
$car2->start();
$car2->stop();
$car2->update(20000);
?>