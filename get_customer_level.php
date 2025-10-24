<?php
session_start();
require_once 'config.php';

if (isset($_POST['customer_id'])) {
    $customer_id = $_POST['customer_id'];
    
    $query = "SELECT membership_level FROM customers WHERE customer_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $customer = $result->fetch_assoc();
    
    echo json_encode(['membership_level' => $customer['membership_level']]);
} else {
    echo json_encode(['error' => 'No customer ID provided']);
}

$conn->close();
?>
