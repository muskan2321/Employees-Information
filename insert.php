<?php include("connection.php")?>

<?php
if(isset($_POST['Add']))
{
    $name =$_POST['name'];
    $email =$_POST['email'];
    $contact =$_POST['contact'];
    $salary =$_POST['salary'];
    $department =$_POST['department'];

    $insert_query = "INSERT INTO employees (name,email,contact,salary,department) VALUES('$name','$email','$contact','$salary','$department')";
    $run = mysqli_query($conn, $insert_query );

    if($run){
        header("Location:index.php");
        exit();
    }
    else{
        echo "error";
    }

}

?>