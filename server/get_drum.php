<?php

include('connection.php');

$stmt = $conn->prepare("SELECT * FROM products WHERE product_category='drum' LIMIT 4");

$stmt->execute();

$drum = $stmt->get_result();


?>