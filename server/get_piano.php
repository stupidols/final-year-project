<?php

include('connection.php');

$stmt = $conn->prepare("SELECT * FROM products WHERE product_category='piano' LIMIT 4");

$stmt->execute();

$piano = $stmt->get_result();


?>