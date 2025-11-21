<?php include("connection.php") ?>

<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];

    $delete_query = "DELETE FROM employees WHERE id = '$id'";
    $delete_query_run = mysqli_query($conn, $delete_query);

    if ($delete_query_run){
        header("Location: index.php");
        exit();
    }
    else{
        echo "id missing";
    }
}


?>