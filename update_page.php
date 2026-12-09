<?php include ('head.php'); ?>
<?php include ('dbcon.php'); ?>

<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
    }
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
if(isset($_POST['update_students'])){
    $F_name = $_POST['F_name'];
    $L_last_name = $_POST['L_last_name'];
    $Age = $_POST['Age'];

    $query = "UPDATE students SET F_name='$F_name', L_last_name='$L_last_name', Age='$Age' WHERE ID=$id";
    $result = mysqli_query($connection, $query);
    
    if(!$result){
        die("Query Failed: " . mysqli_error($connection));
    }
    else{
        header('location:index.php?update_message=Record updated successfully.');
    }
}
?>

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

<?php include('footer.php'); ?>