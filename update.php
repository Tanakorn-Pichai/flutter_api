<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$age = $_POST['age'];
$salary = $_POST['salary'];
$total = $_POST['total'];

$sql = "UPDATE employees 
SET name='$name',age='$age',salary='$salary',total='$total'
WHERE id='$id'";

if($conn->query($sql)){
    echo json_encode(["status"=>"success"]);
}else{
    echo json_encode(["status"=>"error"]);
}

?>