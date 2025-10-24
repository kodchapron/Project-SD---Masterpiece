<?php
include 'config.php'; // Ensure this file contains your database connection

if (isset($_POST['sale_order_id'])) {
    $sale_order_id = $_POST['sale_order_id'];

    // Fetch sale order details
    $query = "SELECT sale_order_date, Customers_customer_id, Employees_employee_id 
              FROM saleorders 
              WHERE sale_order_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $sale_order_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Fetch related order items
        $items_query = "SELECT p.product_name, od.quantity 
                        FROM orderdetails od
                        JOIN products p ON od.Products_product_id = p.product_id
                        WHERE od.Saleorders_sale_order_id = ?";
        $stmt2 = $conn->prepare($items_query);
        $stmt2->bind_param("i", $sale_order_id);
        $stmt2->execute();
        $items_result = $stmt2->get_result();

        $items = [];
        while ($item = $items_result->fetch_assoc()) {
            $items[] = $item;
        }

        echo json_encode([
            "success" => true,
            "sale_order_date" => $row['sale_order_date'],
            "customer_id" => $row['Customers_customer_id'],
            "employee_id" => $row['Employees_employee_id'],
            "items" => $items
        ]);
    } else {
        echo json_encode(["success" => false]);
    }

    $stmt->close();
    $conn->close();
}
?>
