<?php
// Include shared page header/CSS and database connection ($connection)
include ('head.php');
include ('dbcon.php');
?>

<?php
    // Read the student ID from the URL (?id=...) to load existing values into the form
    if(isset($_GET['id'])){
        $id = $_GET['id'];
    }
            // Fetch the current student record matching the given ID
            // PHP code to fetch and display records    
            $query = "SELECT * FROM students WHERE ID = $id"; // Assuming 'users' is your table name
            $result = mysqli_query($connection, $query);
            if(!$result){
                die("Query Failed: " . mysqli_error($connection));
            }
            else{
                $row = mysqli_fetch_assoc($result);
                
    
            }
        
?>

<?php
// Handle form submission when the "Update" button is clicked
if(isset($_POST['update_students'])){
    $F_name = $_POST['F_name'];
    $L_last_name = $_POST['L_last_name'];
    $Age = $_POST['Age'];

    // Update the student's fields in the database for the current ID
    $query = "UPDATE students SET F_name='$F_name', L_last_name='$L_last_name', Age='$Age' WHERE ID=$id";
    $result = mysqli_query($connection, $query);
    
    if(!$result){
        die("Query Failed: " . mysqli_error($connection));
    }
    else{
        // Redirect back to the home page with an update confirmation message
        header('location:index.php?update_message=Record updated successfully.');
    }
}
?>

<!-- Update form pre-filled with existing student data; preserves ?id= in the action URL -->
<form action="update_page.php?id=<?php echo $id; ?>" method="POST">
    <div class="modal-body">

        <div class="mb-3">
            <label for="F_name" class="form-label">First Name</label>
            <input type="text" class="form-control" value="<?php echo $row['F_name']; ?>" name="F_name" placeholder="Enter first name">
        </div>
        <div class="mb-3">
            <label for="L_last_name" class="form-label">Last Name</label>
            <input type="text" class="form-control" value="<?php echo $row['L_last_name']; ?>" name="L_last_name" placeholder="Enter last name">
        </div>
        <div class="mb-3">
            <label for="Age" class="form-label">Age</label>
            <input type="number" class="form-control" value="<?php echo $row['Age']; ?>" name="Age" placeholder="Enter age">
        </div>

    </div>
    <input type="submit" class="btn btn-success" name="update_students" value="Update">
</form>

<?php
// Include shared closing layout tags and Bootstrap JS
include('footer.php');
?>