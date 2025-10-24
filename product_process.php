<?php
session_start();
require_once 'config.php';

$action = $_POST['action'] ?? '';

switch($action) {
    case 'add':
        $name = $conn->real_escape_string($_POST['name']);
        $description = $conn->real_escape_string($_POST['description']);
        $cost_price = floatval($_POST['cost_price']);
        $selling_price = floatval($_POST['selling_price']);
        $amount = intval($_POST['stock']);
        
        $sql = "INSERT INTO products (product_name, description, cost_price, selling_price, amount) 
                VALUES ('$name', '$description', $cost_price, $selling_price, $amount)";
        break;

    case 'edit':
        $id = intval($_POST['product_id']);
        // Redirect to edit page
        header("Location: edit_product.php?product_id=$id");
        exit();
        break;

    case 'delete':
        $id = intval($_POST['id']);
    
        // Check if the product exists
        $check_query = "SELECT * FROM products WHERE product_id = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
    
        if ($result->num_rows > 0) {
            // Product exists, perform soft delete
            $sql = "UPDATE products SET is_deleted = 1 WHERE product_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
    
            if ($stmt->execute()) {
                header("Location: product.php?success=deleted");
                exit();
            } else {
                echo "Error updating is_deleted: " . $stmt->error;
            }
        } else {
            echo "Error: Product not found.";
        }
        break;
        
    case 'update':
        $product_id = $conn->real_escape_string($_POST['product_id']);
        $name = $conn->real_escape_string($_POST['name']);
        $description = $conn->real_escape_string($_POST['description']);
        $cost_price = $conn->real_escape_string($_POST['cost_price']);
        $selling_price = $conn->real_escape_string($_POST['selling_price']);
        $stock = $conn->real_escape_string($_POST['stock']);

        $sql = "UPDATE products 
                SET product_name = '$name',
                    description = '$description',
                    cost_price = '$cost_price',
                    selling_price = '$selling_price',
                    amount = '$stock'
                WHERE product_id = $product_id";

        if ($conn->query($sql) === TRUE) {
            header("Location: product.php");
            exit();
        } else {
            echo "Error updating product: " . $conn->error;
        }
        break;
}

if (!empty($sql)) {
    if ($conn->query($sql) === TRUE) {
        header("Location: product.php");
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>