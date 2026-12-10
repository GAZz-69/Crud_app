            <?php
            // Include database connection ($connection) and shared HTML header/Bootstrap CSS
            include 'dbcon.php'; //  connection file here
            include 'head.php';
            ?>
                <h1 class="display-6 fw-bold mb-2">CRUD App</h1>
                <p class="text-secondary mb-4">
                    Welcome to your simple PHP CRUD application. Manage records cleanly and easily.
                </p>
                //lets see hehere
                <!-- Trigger button to open the "Add A Record" Bootstrap modal -->
                <div class="d-flex justify-content-center mb-4">
                    <button type="button" class="btn btn-light fw-semibold px-4 py-2" data-bs-toggle="modal"
                        data-bs-target="#exampleModal">Add Record</button>
                </div>

                <div class="table-responsive">
                    <table class="table table-dark table-striped table-hover table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">FName</th>
                                <th scope="col">LName</th>
                                <th scope="col">Age</th>
                                <th scope="col">Update</th>
                                <th scope="col">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                // Fetch all student records from the database to populate the table
                                // PHP code to fetch and display records    
                                $query = "SELECT * FROM students"; // Assuming 'users' is your table name
                                $result = mysqli_query($connection, $query);
                                if(!$result){
                                    die("Query Failed: " . mysqli_error($connection));
                                }
                                else{
                                    // Loop through each row and render table cells with Update/Delete links carrying the row ID
                                    while($row = mysqli_fetch_assoc($result)){
                            ?>
                            <tr>
                                <td><?php echo $row['ID']; ?></td>
                                <td><?php echo $row['F_name']; ?></td>
                                <td><?php echo $row['L_last_name']; ?></td>
                                <td><?php echo $row['Age']; ?></td>
                                <td><a href="update_page.php?id=<?php echo $row['ID']; ?>" class="btn btn-sm btn-outline-success">Update</a></td>
                                <td><a href="delete_record.php?id=<?php echo $row['ID']; ?>" class="btn btn-sm btn-outline-danger">Delete</a></td>
                            </tr>
                            <?php
                                    }
                                }
                            ?>

                        </tbody>
                    </table>
                        <!-- Display feedback messages passed via URL query parameters after insert/update/delete -->
                        <?php
                            if(isset($_GET['message'])){
                                echo "<H6>".$_GET['message']."</H6>";
                            }
                        ?> 
                        <?php
                            if(isset($_GET['insert_message'])){
                                echo "<H6>".$_GET['insert_message']."</H6>";
                            }
                        ?>    
                        <?php
                            if(isset($_GET['update_message'])){
                                echo "<H6>".$_GET['update_message']."</H6>";
                            }
                        ?> 
                        <?php
                            if(isset($_GET['delete_message'])){
                                echo "<H6>".$_GET['delete_message']."</H6>";
                            }
                        ?>   
                    <!-- Bootstrap Modal: submits new student data via POST to insert_data.php -->
                    <!-- Modal -->
                    <form action="insert_data.php" method="POST">
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Add A Record</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label for="F_name" class="form-label">First Name</label>          
                                            <input type="text" class="form-control" name="F_name" 
                                                placeholder="Enter first name">
                                        </div>
                                        <div class="mb-3">
                                            <label for="L_last_name" class="form-label">Last Name</label>
                                            <input type="text" class="form-control" name="L_last_name" 
                                                placeholder="Enter last name">
                                        </div>
                                        <div class="mb-3">
                                            <label for="Age" class="form-label">Age</label>
                                            <input type="number" class="form-control" name="Age"  placeholder="Enter age">
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-success" name="add_students" value="Save Record">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            <?php
            // Include shared closing layout tags and Bootstrap JS bundle
            include 'footer.php';
            ?>