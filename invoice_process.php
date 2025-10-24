<?php
session_start();
require_once 'config.php';

$action = $_POST['action'] ?? '';

switch($action) {
    // Create invoice record
    case 'create':
        if (!isset($_POST['sale_order_id']) || empty($_POST['sale_order_id'])) {
            die(json_encode(["success" => false, "message" => "Sale Order ID is required"]));
        }
    
        $sale_order_id = intval($_POST['sale_order_id']); // Ensure it's an integer
    
        $insert_invoice = "INSERT INTO invoices (invoice_date, Saleorders_sale_order_id) 
                           VALUES (CURDATE(), ?)";
        $stmt = $conn->prepare($insert_invoice);
        $stmt->bind_param("i", $sale_order_id);
    
        if ($stmt->execute()) {
            $invoice_id = $conn->insert_id; // Get the newly created invoice ID
            header("Location: total_invoice.php?success=Invoice created&invoice_id=$invoice_id");
            exit();
        } else {
            die(json_encode(["success" => false, "message" => "Error inserting invoice: " . $stmt->error]));
        }
        break;

    case 'edit':
        $id = intval($_POST['invoice_id']);
            // Redirect to edit page
            header("Location: invoice_edit.php?invoice_id=$id");
            exit();
        break;
    
    case 'delete':
        $id = intval($_POST['invoice_id']);
    
        // Begin transaction
        $conn->begin_transaction();
        
        try {
            // Delete the invoice
            $delete_invoice = "DELETE FROM invoices WHERE invoice_id = ?";
            $stmt = $conn->prepare($delete_invoice);
            $stmt->bind_param("i", $id);
            $stmt->execute();
        
            // Commit transaction
            $conn->commit();
            
            header("Location: total_invoice.php?success=Invoice deleted");
            exit();
        } catch (Exception $e) {
            // Rollback transaction in case of an error
            $conn->rollback();
            header("Location: total_invoice.php?error=" . urlencode($e->getMessage()));
            exit();
        }
        break;        

case 'update':
    if (!isset($_POST['invoice_id']) || empty($_POST['invoice_id'])) {
        die(json_encode(["success" => false, "message" => "Invoice ID is required"]));
    }
    
    $invoice_id = intval($_POST['invoice_id']);
    $invoice_date = $_POST['invoice_date'] ?? null;
    $sale_order_id = isset($_POST['sale_order_id']) ? intval($_POST['sale_order_id']) : null;
    $po_reference = isset($_POST['po_reference']) ? intval($_POST['po_reference']) : null;
    $customer_id = isset($_POST['customer_id']) ? intval($_POST['customer_id']) : null;
    $employee_id = isset($_POST['employee_id']) ? intval($_POST['employee_id']) : null;
    
    // Begin transaction
    $conn->begin_transaction();
    
    try {
        // 1. Update the invoice table
        if ($invoice_date) {
            $update_invoice = "UPDATE invoices SET invoice_date = ? WHERE invoice_id = ?";
            $stmt = $conn->prepare($update_invoice);
            $stmt->bind_param("si", $invoice_date, $invoice_id);
            $stmt->execute();
        }
        
        // 2. If sale_order_id is provided, update it in the invoice
        if ($sale_order_id) {
            $update_invoice_so = "UPDATE invoices SET Saleorders_sale_order_id = ? WHERE invoice_id = ?";
            $stmt = $conn->prepare($update_invoice_so);
            $stmt->bind_param("ii", $sale_order_id, $invoice_id);
            $stmt->execute();
            
            // Get the order id for later use
            $order_id_to_update = $sale_order_id;
        } else {
            // Get the sale order ID from the invoice if not provided
            $get_so = "SELECT Saleorders_sale_order_id FROM invoices WHERE invoice_id = ?";
            $stmt = $conn->prepare($get_so);
            $stmt->bind_param("i", $invoice_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $order_id_to_update = $row['Saleorders_sale_order_id'];
        }
        
        // 3. Update the related sale order
        if ($order_id_to_update) {
            $update_fields = [];
            $param_types = "";
            $params = [];
            
            if ($po_reference !== null) {
                $update_fields[] = "po_reference = ?";
                $param_types .= "i"; // INT in your schema
                $params[] = $po_reference;
            }
            
            if ($customer_id) {
                $update_fields[] = "Customers_customer_id = ?";
                $param_types .= "i";
                $params[] = $customer_id;
            }
            
            if ($employee_id) {
                $update_fields[] = "Employees_employee_id = ?";
                $param_types .= "i";
                $params[] = $employee_id;
            }
            
            if (!empty($update_fields)) {
                $update_query = "UPDATE saleorders SET " . implode(", ", $update_fields) . " WHERE sale_order_id = ?";
                $param_types .= "i";
                $params[] = $order_id_to_update;
                
                $stmt = $conn->prepare($update_query);
                
                // Use call_user_func_array to bind parameters dynamically
                if ($params) {
                    $bind_params = array_merge([$param_types], $params);
                    $ref_params = [];
                    foreach($bind_params as $key => $value) {
                        $ref_params[$key] = &$bind_params[$key];
                    }
                    call_user_func_array([$stmt, 'bind_param'], $ref_params);
                }
                
                $stmt->execute();
            }
        }
        
        // ADD YOUR NEW CODE HERE:
        // If address is provided, update it in the customers table
        if (isset($_POST['address']) && !empty($_POST['address']) && $customer_id) {
            $update_address = "UPDATE customers SET address = ? WHERE customer_id = ?";
            $stmt = $conn->prepare($update_address);
            $stmt->bind_param("si", $_POST['address'], $customer_id);
            $stmt->execute();
        }
        
        // Commit transaction
        $conn->commit();
        
        header("Location: total_invoice.php?success=Invoice updated&invoice_id=$invoice_id");
        exit();
    } catch (Exception $e) {
        // Rollback transaction in case of an error
        $conn->rollback();
        die(json_encode(["success" => false, "message" => "Error updating invoice: " . $e->getMessage()]));
    }
    
    break;

}

if (!empty($sql)) {
    if ($conn->query($sql) === TRUE) {
        header("Location: sale.php");
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>