<?php include("connection.php") ?>
<?php include("header.php") ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Employee Information</h4>
                </div>
                <div class="card-body">
                     <form action="insert.php" method="POST">
                            <div class="mb-3">
                                <label for="name" class="form-label">NAME</label>
                                <input type="text" class="form-control" id="name" name="name" >
                                
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="text" class="form-control" id="email" name="email" >
                            </div>
                            <div class="mb-3">
                                <label for="contact" class="form-label">CONTACT</label>
                                <input type="text" class="form-control" id="contact" name="contact" >
                            </div>
                            <div class="mb-3">
                                <label for="salary" class="form-label">SALARY</label>
                                <input type="number" class="form-control" id="salary" name="salary" >
                            </div>
                            <div class="mb-3">
                                <label for="department" class="form-label">DEPARTMENT</label>
                                <input type="text" class="form-control" id="department" name="department" >
                            </div>
                           
                            <button type="submit" class="btn btn-primary" name="Add">Add Employee Deatils</button>
                            </form>
                </div>
            </div>
        </div>
    </div>
</div>
   
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>List Of Employee Information</h4>
                </div>
                <div class="card-body">
                      <table class="table">
                            <thead>
                                <tr>
                                <th scope="col">ID</th>
                                <th scope="col">NAME</th>
                                <th scope="col">EMAIL</th>
                                <th scope="col">CONTACT</th>
                                <th scope="col">SALARY</th>
                                <th scope="col">DEPARTMENT</th>
                                <th scope="col">Edit</th>
                                <th scope="col">Delete</th>
                                </tr>
                            </thead>    
                        <tbody>
                            <?php
                                $select_query = "SELECT * FROM employees";
                                $select_query_run = mysqli_query($conn, $select_query);

                                if(mysqli_num_rows( $select_query_run)>0){
                            ?>
                            <tr>
                                <?php
                                $id = 1;
                                 while($row = mysqli_fetch_array($select_query_run)){
                                 
                                ?>
                                <td ><?php echo $id++; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['contact']; ?></td>
                                <td><?php echo $row['salary']; ?></td>
                                <td><?php echo $row['department']; ?></td>
                                <td>
                                    <a href="update.php?id=<?php  echo $row['id']; ?>" class="btn btn-success">Edit</a>
                                </td>
                                <td>
                                    <a href="delete.php?id=<?php  echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                                </td>

                            </tr>
                            <?php
                               }
                            ?>
                            
                        </tbody>
                        <?php
                            }
                                else{
                                   echo "No Record Found";
                                }
                        ?>
                        </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include("footer.php") ?>