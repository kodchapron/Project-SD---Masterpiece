<?php
session_start();
require_once 'config.php';

$action = $_POST['action'] ?? '';

switch($action) {
    case 'create':
        $sale_date = $conn->real_escape_string($_POST['sale_date']);
        $po_reference = $conn->real_escape_string($_POST['po_reference']);
        $customer_id = $conn->real_escape_string($_POST['customer_id']);
        $employee_id = $conn->real_escape_string($_POST['employee_id']);
        $order_items = json_decode($_POST['order_items'], true);

        $conn->begin_transaction();

        try {
            // Insert into saleorders
            $insert_sale = "INSERT INTO saleorders (sale_order_date, po_reference, Customers_customer_id, Employees_employee_id) 
                           VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_sale);
            $stmt->bind_param("ssii", $sale_date, $po_reference, $customer_id, $employee_id);
            $stmt->execute();
            
            $sale_order_id = $conn->insert_id;

            // Insert order details and update stock
            if (!empty($order_items)) {
                foreach ($order_items as $item) {
                    $product_id = $conn->real_escape_string($item['product_id']);
                    $quantity = $conn->real_escape_string($item['quantity']);
                    
                    // Insert order detail
                    $sql = "INSERT INTO orderdetails (Saleorders_sale_order_id, Products_product_id, quantity) 
                            VALUES ($sale_order_id, $product_id, $quantity)";
                    
                    if ($conn->query($sql) === TRUE) {
                        // Update product stock
                        $update_stock = "UPDATE products 
                                       SET amount = amount - $quantity 
                                       WHERE product_id = $product_id";
                        if ($conn->query($update_stock) !== TRUE) {
                            echo "Error updating stock: " . $conn->error;
                        }
                    } else {
                        echo "Error inserting order details: " . $conn->error;
                    }
                }
            }

            $conn->commit();
            header("Location: sale.php?id=" . $sale_order_id);
            exit;

        } catch (Exception $e) {
            $conn->rollback();
            header('Location: sale.php?error=' . urlencode($e->getMessage()));
            exit;
        }
        break;

    case 'edit':
        $id = intval($_POST['sale_order_id']);
        header("Location: sale_edit.php?sale_order_id=$id");
        exit();
        break;
    
    case 'delete':
        $id = intval($_POST['sale_order_id']);
        
        $conn->begin_transaction();
        
        try {
            // First get the details to restore stock quantities
            $get_details = "SELECT Products_product_id, quantity FROM orderdetails WHERE Saleorders_sale_order_id = ?";
            $stmt = $conn->prepare($get_details);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            while ($row = $result->fetch_assoc()) {
                $product_id = $row['Products_product_id'];
                $quantity = $row['quantity'];
                
                $update_stock = "UPDATE products SET amount = amount + ? WHERE product_id = ?";
                $stock_stmt = $conn->prepare($update_stock);
                $stock_stmt->bind_param("ii", $quantity, $product_id);
                $stock_stmt->execute();
            }
            
            // Delete the order details first (child records)
            $delete_details = "DELETE FROM orderdetails WHERE Saleorders_sale_order_id = ?";
            $detail_stmt = $conn->prepare($delete_details);
            $detail_stmt->bind_param("i", $id);
            $detail_stmt->execute();
            
            // Now delete the sale order (parent record)
            $delete_order = "DELETE FROM saleorders WHERE sale_order_id = ?";
            $order_stmt = $conn->prepare($delete_order);
            $order_stmt->bind_param("i", $id);
            $order_stmt->execute();
            
            $conn->commit();
            header("Location: sale.php?success=1");
            exit();
            
        } catch (Exception $e) {
            $conn->rollback();
            header("Location: sale.php?error=" . urlencode($e->getMessage()));
            exit();
        }
        break;

    case 'update':
        if (isset($_POST['cancel'])) {
            header("Location: sale.php");
            exit();
        }
    
        $sale_order_id = $_POST['sale_order_id'];
        $sale_date = $_POST['sale_date'];
        $po_reference = $_POST['po_reference'];
        $customer_id = $_POST['customer_id'];
        $employee_id = $_POST['employee_id'];
        
        // Get the submitted changes
        $items_to_add = isset($_POST['items_to_add']) ? json_decode($_POST['items_to_add'], true) : [];
        $items_to_remove = isset($_POST['items_to_remove']) ? json_decode($_POST['items_to_remove'], true) : [];
        $quantity_changes = isset($_POST['quantity_changes']) ? json_decode($_POST['quantity_changes'], true) : [];
        
        $conn->begin_transaction();
        try {
            // Update sale order main information
            $update_sale = "UPDATE saleorders 
                            SET sale_order_date = ?, 
                                po_reference = ?, 
                                Customers_customer_id = ?, 
                                Employees_employee_id = ? 
                            WHERE sale_order_id = ?";
            $stmt = $conn->prepare($update_sale);
            $stmt->bind_param("ssiii", $sale_date, $po_reference, $customer_id, $employee_id, $sale_order_id);
            $stmt->execute();
            
            // Process items to remove
            foreach ($items_to_remove as $item) {
                $product_id = $item['product_id'];
                $quantity = $item['quantity'];
                
                // Delete from orderdetails
                $delete_query = "DELETE FROM orderdetails 
                                 WHERE Products_product_id = ? 
                                 AND Saleorders_sale_order_id = ?";
                $stmt = $conn->prepare($delete_query);
                $stmt->bind_param("ii", $product_id, $sale_order_id);
                $stmt->execute();
                
                // Update product stock (return to inventory)
                $update_stock = "UPDATE products 
                                 SET amount = amount + ? 
                                 WHERE product_id = ?";
                $stmt = $conn->prepare($update_stock);
                $stmt->bind_param("ii", $quantity, $product_id);
                $stmt->execute();
            }
            
            // Process items to add
            foreach ($items_to_add as $item) {
                $product_id = $item['product_id'];
                $quantity = $item['quantity'];
                $price = $item['price'];
                
                // Check if product already exists in order
                $check_query = "SELECT * FROM orderdetails 
                               WHERE Products_product_id = ? 
                               AND Saleorders_sale_order_id = ?";
                $stmt = $conn->prepare($check_query);
                $stmt->bind_param("ii", $product_id, $sale_order_id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    // Update existing record
                    $row = $result->fetch_assoc();
                    $new_quantity = $row['quantity'] + $quantity;
                    
                    $update_query = "UPDATE orderdetails 
                                    SET quantity = ? 
                                    WHERE Products_product_id = ? 
                                    AND Saleorders_sale_order_id = ?";
                    $stmt = $conn->prepare($update_query);
                    $stmt->bind_param("iii", $new_quantity, $product_id, $sale_order_id);
                    $stmt->execute();
                } else {
                    // Insert new record
                    $insert_query = "INSERT INTO orderdetails 
                                    (Products_product_id, Saleorders_sale_order_id, quantity) 
                                    VALUES (?, ?, ?)";
                    $stmt = $conn->prepare($insert_query);
                    $stmt->bind_param("iii", $product_id, $sale_order_id, $quantity);
                    $stmt->execute();
                }
                
                // Update product stock
                $update_stock = "UPDATE products 
                                 SET amount = amount - ? 
                                 WHERE product_id = ?";
                $stmt = $conn->prepare($update_stock);
                $stmt->bind_param("ii", $quantity, $product_id);
                $stmt->execute();
            }
            
            // Process quantity changes
            foreach ($quantity_changes as $change) {
                $product_id = $change['product_id'];
                $old_quantity = $change['old_quantity'];
                $new_quantity = $change['new_quantity'];
                $quantity_diff = $new_quantity - $old_quantity;
                
                // Update orderdetail quantity
                $update_query = "UPDATE orderdetails 
                                SET quantity = ? 
                                WHERE Products_product_id = ? 
                                AND Saleorders_sale_order_id = ?";
                $stmt = $conn->prepare($update_query);
                $stmt->bind_param("iii", $new_quantity, $product_id, $sale_order_id);
                $stmt->execute();
                
                // Update product stock
                if ($quantity_diff != 0) {
                    $update_stock = "UPDATE products 
                                    SET amount = amount - ? 
                                    WHERE product_id = ?";
                    $stmt = $conn->prepare($update_stock);
                    $stmt->bind_param("ii", $quantity_diff, $product_id);
                    $stmt->execute();
                }
            }
            
            $conn->commit();
            header("Location: sale.php?id=" . $sale_order_id);
            exit;
            
        } catch (Exception $e) {
            $conn->rollback();
            header('Location: sale.php?error=' . urlencode($e->getMessage()));
            exit;
        }
        break;
}

$conn->close();
?>
