<?php
include 'db.php';

$name = $_POST['name'];
$age = $_POST['age'];
$salary = $_POST['salary'];
$total = $_POST['total'];

$sql = "INSERT INTO employees(name,age,salary,total)
VALUES('$name','$age','$salary','$total')";

if($conn->query($sql)){
    echo json_encode(["status"=>"success"]);
}else{
    echo json_encode(["status"=>"error"]);
}

?>