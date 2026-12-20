<?php
class BankAccount{
    //Attributes
    private $accountHolderName;
    private $accountNumber;
    private $balance;

    //constructor
    function __construct($name,$accNo,$balance){
        $this->accountHolderName=$name;
        $this->accountNumber=$accNo;
        $this->balance=$balance;
    }
    //Deposit method
    function deposit($amount){
        $this->balance+=$amount;
        echo "You deposited:".$amount."<br>";
    }
    //withraw method
    function withraw($amount){
        if($amount<=$this->balance)
            {
        $this->balance-=$amount;
        echo "your withraw amount:".$amount."<br>";
            }
        else{
            echo "insufficient amount<br>";
        }

    }
    //check amount
    function checkAmount(){
        echo "your total balance is:".$this->balance."<br><br>";
    }
    //display account balance
    function displayDetails(){
        echo "Account holder name:".$this->accountHolderName."<br>";
        echo "Account number:".$this->accountNumber."<br>";
        echo "Balance:".$this->balance."<br><br>";
    }


}
//create object
$account=new BankAccount("Bishal","845241701586",10000);
//demonstrate operation
$account->displayDetails();
//deposit amount
$account->deposit(50000);
$account->checkAmount();
//withraw amount
$account->withraw(2000);
$account->checkAmount();


?>