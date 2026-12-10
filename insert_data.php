<?php
// Include database connection ($connection)
include 'dbcon.php';

// Process the form only when the "Save Record" button (name="add_students") is submitted
if(isset($_POST['add_students'])){
    // Retrieve submitted form fields via POST
    $F_name = $_POST['F_name'];
    $L_last_name = $_POST['L_last_name'];   
    $Age = $_POST['Age'];

    // Basic validation: ensure First Name is not blank before inserting
    if($F_name == "" || empty($F_name)) {
        header('location:index.php?message=you need to fill the frild');
    }
    else{
        // Insert the new student record into the students table
        $query = "INSERT INTO students (F_name, L_last_name, Age) VALUES ('$F_name', '$L_last_name', '$Age')";

        $result = mysqli_query($connection, $query);
        if(!$result){
            die("Query Failed: " . mysqli_error($connection));
        }
        else{
            // Redirect back to the home page with a success message
            header('location:index.php?message=Record added successfully.');
        }
    }
}