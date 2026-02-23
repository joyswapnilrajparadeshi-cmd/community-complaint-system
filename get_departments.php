<?php
include("db.php"); // your database connection

if(isset($_GET['category'])){
    $category = $conn->real_escape_string($_GET['category']);
    $result = $conn->query("SELECT id, name FROM departments WHERE category='$category'");
    $departments = [];
    if($result && $result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $departments[] = $row;
        }
    }
    header('Content-Type: application/json');
    echo json_encode($departments);
    exit();
}
?>
