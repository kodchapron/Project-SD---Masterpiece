<?php
session_start();
require_once 'config.php';

$action = $_POST['action'] ?? '';

switch($action) {
    case 'add':
        $name = $conn->real_escape_string($_POST['name']);
        $position = $conn->real_escape_string($_POST['position']);
        
        $sql = "INSERT INTO employees (employee_name, position) VALUES ('$name', '$position')";
        break;

    case 'edit':
        $id = intval($_POST['id']);
        // Redirect to edit page
        header("Location: edit_employee.php?employee_id=$id");
        exit();
        break;

    case 'delete':
        $id = intval($_POST['id']);
        $sql = "UPDATE employees SET is_deleted = 1 WHERE employee_id = $id";
        if ($conn->query($sql) === TRUE) {
            header("Location: employee.php");
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
        break;

    case 'update':
        $employee_id = $conn->real_escape_string($_POST['employee_id']);
        $name = $conn->real_escape_string($_POST['name']);
        $position = $conn->real_escape_string($_POST['position']);

        $sql = "UPDATE employees 
                SET employee_name = '$name', 
                    position = '$position' 
                WHERE employee_id = $employee_id";

        if ($conn->query($sql) === TRUE) {
            header("Location: employee.php");
            exit();
        } else {
            echo "Error updating employee: " . $conn->error;
        }
        break;
}

if (!empty($sql)) {
    if ($conn->query($sql) === TRUE) {
        header("Location: employee.php");
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
