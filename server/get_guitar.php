<?php

include('connection.php');

$stmt = $conn->prepare("SELECT * FROM products WHERE product_category='guitar' LIMIT 4");

$stmt->execute();

$guitar = $stmt->get_result();


?>