<?php
session_start();
include('connection.php');

if(isset($_POST['cod_btn']) && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    $order_status = 'paid'; // Assuming the status needs to be set to 'paid'
    $user_id = $_SESSION['user_id'];
    $payment_date = date('Y-m-d H:i:s');

    // Update order status to 'paid'
    $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
    $stmt->bind_param('si', $order_status, $order_id);
    $stmt->execute();

    // Store payment info in the payments table
    $order_total_price = $_POST['order_total_price']; // Assuming this is available

    $stmt1 = $conn->prepare("INSERT INTO payments (order_id, user_id, amount, payment_date) VALUES (?, ?, ?, ?)");
    $stmt1->bind_param('iids', $order_id, $user_id, $order_total_price, $payment_date);
    $stmt1->execute();

    // Redirect to account.php with a success message
    header('Location: ../account.php?payment_message=Paid successfully. Thank you!');
    exit;
} else {
    // Redirect if 'cod_btn' or 'order_id' is not set
    header('Location: ../account.php?error=Invalid request');
    exit;
}
?>
