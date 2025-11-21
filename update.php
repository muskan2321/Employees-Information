<?php include("connection.php") ?>
<?php include("header.php") ?>

<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];

       $select_query = "SELECT * FROM employees WHERE id='$id'";
       $select_query_run = mysqli_query($conn, $select_query);
       if(mysqli_num_rows( $select_query_run)>0){
        $row = mysqli_fetch_array($select_query_run);
    }
    }
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Employee Information</h4>
                </div>
                <div class="card-body">
                     <form action="" method="POST">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            <div class="mb-3">
                                <label for="name" class="form-label">NAME</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo $row['name']; ?>">
                                
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="text" class="form-control" id="email" name="email" value="<?php echo $row['email']; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="contact" class="form-label">CONTACT</label>
                                <input type="text" class="form-control" id="contact" name="contact" value="<?php echo $row['contact']; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="salary" class="form-label">SALARY</label>
                                <input type="number" class="form-control" id="salary" name="salary" value="<?php echo $row['salary']; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="department" class="form-label">DEPARTMENT</label>
                                <input type="text" class="form-control" id="department" name="department" value="<?php echo $row['department'];?>">
                            </div>
                           
                            <button type="submit" class="btn btn-primary" name="update">Update Added Employee Deatils</button>
                            </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name =$_POST['name'];
    $email =$_POST['email'];
    $contact =$_POST['contact'];
    $salary =$_POST['salary'];
    $department =$_POST['department'];

    $update_query = "UPDATE employees SET
                    name = '$name',
                    email = '$email',
                    contact = '$contact',
                    salary = '$salary',
                    department = '$department'

                    WHERE id = '$id'";

    $update_query_run = mysqli_query($conn, $update_query);
    if($update_query_run){
        header("Location: index.php");
        exit();
    }
    else{
        echo "not updated";
    }
}

?>
<?php include("footer.php") ?>