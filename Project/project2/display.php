<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <a href="form.php"><button class="btn btn-primary">Add user</button></a>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">Id</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Mobile</th>
      <th scope="col">Password</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $con=mysqli_connect("localhost","root","Bishal@12","crudoperation");
    $query="select * from crud";
    $execute=mysqli_query($con,$query);
    if($execute){
        while($row=mysqli_fetch_assoc($execute)){
            $id=$row['id'];
            $name=$row['name'];
             $email=$row['email'];
              $mobile=$row['mobile'];
               $password=$row['password'];

               echo "<tr>
    <td>$id</td>
    <td>$name</td>
    <td>$email</td>
    <td>$mobile</td>
    <td>$password</td>
    <td>
        <a href='update.php?updateid=$id' class='btn btn-primary text-light'>Update</a>
        <a href='delete.php?deleteid=$id' class='btn btn-danger text-light'>Delete</a>
    </td>
</tr>";

        }
        
    }
    ?>
  </tbody>
</table>
</body>
</html>