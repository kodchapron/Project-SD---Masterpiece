<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Get logged-in user ID from session
$user_id = $_SESSION['user_id']; 

// Fetch user details
$sql = "SELECT username FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Close statement
$stmt->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audible Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(45deg, #D8B5FF, #FFC8E2, #A0E7E5, #FFD166);
            background-size: 300% 300%;
            animation: gradient 15s ease infinite;
            color: #3A3A3A;
            line-height: 1.6;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        header {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: #000000;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .logo i {
            color: #3A3A3A;
        }

        nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 0.5rem;
            margin-bottom: 2rem;
        }

        nav ul {
            max-width: 1200px;
            margin: 0 auto;
            list-style: none;
            display: flex;
            gap: 2rem;
            justify-content: center;
        }

        nav a {
            color: #4B4B4B;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        nav a:hover {
            background: linear-gradient(45deg, #D8B5FF, #FFC8E2);
            transform: translateY(-2px);
        }

        main {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            margin-bottom: 2rem;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h2 {
            color: #000000;
            margin-bottom: 1rem;
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            position: relative;
            margin: 0.5rem 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #4B4B4B;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .input-with-icon {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
            font-size: 1rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 1rem 1.5rem;
            border: 2px solid #D8B5FF;
            border-radius: 25px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #3A3A3A;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            transition: all 0.3s ease;
        }

        .input-with-icon input {
            padding-left: 3rem;
        }

        .form-group select {
            padding-right: 3rem;
        }

        .form-group:has(select)::after {
            content: '\f107';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 1.5rem;
            top: 65%;
            transform: translateY(-50%);
            color: #3A3A3A;
            pointer-events: none;
            font-size: 1.2rem;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #A0E7E5;
            box-shadow: 0 0 10px rgba(160, 231, 229, 0.3);
        }

        .form-group input::placeholder,
        .form-group select:invalid {
            color: #9CA3AF;
            font-size: 1rem;
        }

        .form-actions {
            display: flex;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            min-width: 140px;
            background: linear-gradient(45deg, #D8B5FF, #FFC8E2);
            color: #3A3A3A;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(216, 181, 255, 0.4);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            overflow: hidden;
            margin-top: 1.5rem;
        }

        th, td {
            padding: 1rem 1.5rem;
            text-align: left;
            border-bottom: 1px solid #D8B5FF;
        }

        th {
            background: rgba(216, 181, 255, 0.3);
            color: #000000;
            font-weight: 600;
        }

        .status-badge {
            padding: 0.25rem 1rem;
            border-radius: 25px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .status-completed {
            background: #A0E7E5;
            color: #3A3A3A;
        }

        .status-pending {
            background: #FFD166;
            color: #3A3A3A;
        }

        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
                align-items: center;
            }
            
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .modal-content {
            position: relative;
            width: 90%;
            max-width: 500px;
            margin: 2rem auto;
        }

        .status-manager {
            background: #D8B5FF;  /* Purple */
            color: #3A3A3A;
        }

        .status-instructor {
            background: #A0E7E5;  /* Turquoise */
            color: #3A3A3A;
        }

        .status-technician {
            background: #FFD166;  /* Yellow */
            color: #3A3A3A;
        }

        .status-sales {
            background: #FFC8E2;  /* Pink */
            color: #3A3A3A;
        }

        td .btn {
            padding: 8px 16px;
            font-size: 0.875rem;
        }

        td .btn i {
            margin-right: 5px;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.5);
            transition: all 0.3s ease;
        }

        td {
            vertical-align: middle;
        }

        .table-card {
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-guitar"></i>
                <h1>Audible</h1>
            </div>
            <div class="user-info">
                <span>Welcome, <?= isset($user['username']) ? htmlspecialchars($user['username']) : 'Guest'; ?></span>
                <a href="logout.php" class="btn"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="home.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="employee.php"><i class="fas fa-users"></i> Employees</a></li>
            <li><a href="product.php"><i class="fas fa-guitar"></i> Products</a></li>
            <li><a href="customer.php"><i class="fas fa-user-group"></i> Customers</a></li>
            <li><a href="sale.php"><i class="fas fa-shopping-cart"></i> Sales</a></li>
            <li><a href="total_invoice.php"><i class="fas fa-file-invoice"></i> Invoices</a></li>
            <li><a href="report.php"><i class="fas fa-chart-line"></i> Reports</a></li>
        </ul>
    </nav>

    <main>
        <div class="card">
            <h2><i class="fas fa-user-plus"></i> Add New Employee</h2>
            <form action="employee_process.php" method="POST" class="product-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Employee Name</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" id="name" name="name" placeholder="Enter employee name" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="position">Position</label>
                        <select id="position" name="position" required>
                            <option value="" disabled selected>Select Position</option>
                            <option value="Store Manager">Store Manager</option>
                            <option value="Assistant Manager">Assistant Manager</option>
                            <option value="Sales Associate">Sales Associate</option>
                            <option value="Senior Sales Associate">Senior Sales Associate</option>
                            <option value="Guitar Specialist">Guitar Specialist</option>
                            <option value="Keyboard Instructor">Keyboard Instructor</option>
                            <option value="Piano Department Lead">Piano Department Lead</option>
                            <option value="Bass Specialist">Bass Specialist</option>
                            <option value="Drum Department Lead">Drum Department Lead</option>
                            <option value="Brass & Woodwind Specialist">Brass & Woodwind Specialist</option>
                            <option value="Repair Technician">Repair Technician</option>
                            <option value="Customer Service Representative">Customer Service Representative</option>
                            <option value="Inventory Manager">Inventory Manager</option>
                            <option value="Lesson Coordinator">Lesson Coordinator</option>
                            <option value="Accounting Specialist">Accounting Specialist</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="action" value="add" class="btn">
                        <i class="fas fa-plus"></i> Add Employee
                    </button>
                    <button type="reset" class="btn">
                        <i class="fas fa-undo"></i> Reset
                    </button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2><i class="fas fa-users"></i> Employee List</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $query = "SELECT * FROM employees WHERE is_deleted = 0"; // Exclude soft-deleted employees
                    $result = mysqli_query($conn, $query);
                    if ($result) {
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>#{$row['employee_id']}</td>";
                            echo "<td>{$row['employee_name']}</td>";
                            echo "<td><span class='status-badge status-" . strtolower(str_replace(' ', '', $row['position'])) . "'>{$row['position']}</span></td>";
                            echo "<td>
                                    <a href='employee_edit.php?id={$row['employee_id']}' class='btn' style='padding:5px 10px;'>
                                        <i class='fas fa-edit'></i>
                                    </a>
                                    <form action='employee_process.php' method='POST' style='display:inline;'>
                                        <input type='hidden' name='id' value='{$row['employee_id']}'>
                                        <button type='submit' name='action' value='delete' class='btn' style='padding:5px 10px;'>
                                            <i class='fas fa-trash'></i>
                                        </button>
                                    </form>
                                </td>";
                            echo "</tr>";
                        }
                    }
                    $conn->close();
                ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
