<?php
$con=mysqli_connect("localhost","root","Bishal@12","crudoperation");
if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];
    $sql="DELETE FROM crud where id=$id";
    $execute=mysqli_query($con,$sql);
    if($execute){
        header("location:display.php");
    }
}
?>