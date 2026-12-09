<?php include ('dbcon.php'); ?>

<?php

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
    
        $query = "DELETE FROM students WHERE ID = {$_GET['id']}";
        $result = mysqli_query($connection, $query);
        if (!$result) {
            echo "Error deleting record: " . mysqli_error($connection);
        } else {
            header('location:index.php?delete_message=Record deleted successfully.');
            exit();
        }
    }
?>