<?php
include 'dbcon.php';
if(isset($_POST['add_students'])){
    $F_name = $_POST['F_name'];
    $L_last_name = $_POST['L_last_name'];   
    $Age = $_POST['Age'];

    if($F_name == "" || empty($F_name)) {
        header('location:index.php?message=you need to fill the frild');
    }
    else{
        $query = "INSERT INTO students (F_name, L_last_name, Age) VALUES ('$F_name', '$L_last_name', '$Age')";

        $result = mysqli_query($connection, $query);
        if(!$result){
            die("Query Failed: " . mysqli_error($connection));
        }
        else{
            header('location:index.php?message=Record added successfully.');
        }
    }
}