<?php
session_start();
require_once 'config.php';

$action = $_POST['action'] ?? '';

switch($action) {
    case 'add':
        $contact_name = $conn->real_escape_string($_POST['name']);
        $address = $conn->real_escape_string($_POST['address']);
        $membership = $conn->real_escape_string($_POST['membership']);
        
        $sql = "INSERT INTO customers (key_contact_name, address, membership_level) 
                VALUES ('$contact_name', '$address', '$membership')";
        break;

    case 'edit':
        $id = intval($_POST['customer_id']);
        // Redirect to edit page
        header("Location: edit_customer.php?customer_id=$id");
        exit();
        break;

    case 'delete':
        $id = intval($_POST['customer_id']);
        $sql = "UPDATE customers SET is_deleted = 1 WHERE customer_id = $id";
        if ($conn->query($sql) === TRUE) {
            header("Location: customer.php");
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
        break;

    case 'update':
        $customer_id = $conn->real_escape_string($_POST['customer_id']);
        $name = $conn->real_escape_string($_POST['name']);
        $membership = $conn->real_escape_string($_POST['membership']);
        $address = $conn->real_escape_string($_POST['address']);

        $sql = "UPDATE customers 
                SET key_contact_name = '$name',
                    membership_level = '$membership',
                    address = '$address'
                WHERE customer_id = $customer_id";

        if ($conn->query($sql) === TRUE) {
            header("Location: customer.php");
            exit();
        } else {
            echo "Error updating customer: " . $conn->error;
        }
        break;
}

if (!empty($sql)) {
    if ($conn->query($sql) === TRUE) {
        header("Location: customer.php");
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
