<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $sale_order_id = $_POST['sale_order_id'];
    $quantity = $_POST['quantity'];

    // Start transaction
    $conn->begin_transaction();

    try {
        // Delete the order detail
        $delete_query = "DELETE FROM orderdetails 
                        WHERE Products_product_id = ? 
                        AND Saleorders_sale_order_id = ?";
        $stmt = $conn->prepare($delete_query);
        $stmt->bind_param("ii", $product_id, $sale_order_id);
        $delete_result = $stmt->execute();

        // Update product stock
        $update_query = "UPDATE products 
                        SET amount = amount + ? 
                        WHERE product_id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("ii", $quantity, $product_id);
        $update_result = $stmt->execute();

        if ($delete_result && $update_result) {
            $conn->commit();
            echo json_encode(['success' => true]);
        } else {
            throw new Exception("Failed to update database");
        }
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}

$conn->close();
?> 