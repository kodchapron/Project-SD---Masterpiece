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
        // Check if product already exists in order
        $check_query = "SELECT * FROM orderdetails 
                       WHERE Products_product_id = ? 
                       AND Saleorders_sale_order_id = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("ii", $product_id, $sale_order_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            throw new Exception("This product is already in the order");
        }

        // Check stock availability and get selling_price
        $stock_query = "SELECT amount, selling_price FROM products WHERE product_id = ?";
        $stmt = $conn->prepare($stock_query);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $product_result = $stmt->get_result();
        $product_data = $product_result->fetch_assoc();
        
        if (!$product_data) {
            throw new Exception("Product not found");
        }

        if ($product_data['amount'] < $quantity) {
            throw new Exception("Not enough stock available");
        }

        // Add order detail
        $insert_query = "INSERT INTO orderdetails 
                        (Products_product_id, Saleorders_sale_order_id, quantity) 
                        VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("iii", $product_id, $sale_order_id, $quantity);
        $insert_result = $stmt->execute();

        // Update product stock
        $update_query = "UPDATE products 
                        SET amount = amount - ? 
                        WHERE product_id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("ii", $quantity, $product_id);
        $update_result = $stmt->execute();

        if ($insert_result && $update_result) {
            $conn->commit();
            echo json_encode([
                'success' => true,
                'selling_price' => $product_data['selling_price']
            ]);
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