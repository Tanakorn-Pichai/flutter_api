<?php
include 'db.php';

$result = $conn->query("SELECT * FROM employees");

$data = array();

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);

?>