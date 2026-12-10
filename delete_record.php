<?php
// Include database connection ($connection)
include ('dbcon.php');
?>

<?php
    // Verify that a student ID was passed in the URL query string (?id=...)
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
    
        // Delete the matching student record from the database
        $query = "DELETE FROM students WHERE ID = {$_GET['id']}";
        $result = mysqli_query($connection, $query);

        if (!$result) {
            echo "Error deleting record: " . mysqli_error($connection);
        } else {
            // Redirect back to the home page with a confirmation message
            header('location:index.php?delete_message=Record deleted successfully.');
            exit();
        }
    }
?>