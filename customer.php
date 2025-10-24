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

        .btn {
            background: linear-gradient(45deg, #D8B5FF, #FFC8E2);
            color: #3A3A3A;
            padding: 1rem 2rem;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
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
        }

        th, td {
            padding: 1rem;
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

        .status-standard {
            background: #D8B5FF;
            color: #3A3A3A;
        }

        .status-premium {
            background: #FFD166;
            color: #3A3A3A;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .form-group {
            position: relative;
            margin: 0.3rem 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.3rem;
            color: #4B4B4B;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon input,
        .input-with-icon select,
        .input-with-icon textarea {
            width: 100%;
            padding: 0.8rem 3rem 0.8rem 1.2rem;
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

        .input-with-icon textarea {
            min-height: 100px;
            resize: vertical;
        }

        .input-icon {
            position: absolute;
            right: 1.5rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
            font-size: 1.1rem;
            pointer-events: none;
        }

        .input-with-icon textarea + .input-icon {
            top: 2rem;
            transform: none;
        }

        .input-with-icon select {
            background: rgba(255, 255, 255, 0.9);
        }

        .input-with-icon input:focus,
        .input-with-icon select:focus,
        .input-with-icon textarea:focus {
            outline: none;
            border-color: #A0E7E5;
            box-shadow: 0 0 10px rgba(160, 231, 229, 0.3);
        }

        .input-with-icon input::placeholder,
        .input-with-icon textarea::placeholder,
        .input-with-icon select:invalid {
            color: #9CA3AF;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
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
            <h2><i class="fas fa-user-plus"></i> Add New Customer</h2>
            <form action="customer_process.php" method="POST" class="product-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Customer Name</label>
                        <div class="input-with-icon">
                            <input type="text" id="name" name="name" placeholder="Enter customer name" required>
                            <i class="fas fa-user input-icon"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="membership">Membership</label>
                        <div class="input-with-icon">
                            <select id="membership" name="membership" required>
                                <option value="" disabled selected>Select Membership</option>
                                <option value="Standard">Standard</option>
                                <option value="Premium">Premium</option>
                            </select>
                            <i class="fas fa-star input-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="address">Address</label>
                        <div class="input-with-icon">
                            <textarea id="address" name="address" placeholder="Enter address"></textarea>
                            <i class="fas fa-location-dot input-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="action" value="add" class="btn">
                        <i class="fas fa-plus"></i> Add Customer
                    </button>
                    <button type="reset" class="btn">
                        <i class="fas fa-undo"></i> Reset
                    </button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2><i class="fas fa-user-group"></i> Customer List</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Membership</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "SELECT * FROM customers WHERE is_deleted = 0"; // Exclude soft-deleted products
                        $result = mysqli_query($conn, $query);
                        if ($result) {
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>#{$row['customer_id']}</td>";
                                echo "<td>{$row['key_contact_name']}</td>";
                                echo "<td>{$row['address']}</td>";
                                echo "<td><span class='status-badge status-" . strtolower($row['membership_level']) . "'>{$row['membership_level']}</span></td>";
                                echo "<td>
                                        <form action='customer_process.php' method='POST' style='display:inline;'>
                                            <input type='hidden' name='customer_id' value='{$row['customer_id']}'>
                                            <a href='customer_edit.php?id={$row['customer_id']}' class='btn' style='padding:5px 10px; margin-right: 5px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px;'>
                                                <i class='fas fa-edit'></i>
                                            </a>
                                        </form>
                                        <form action='customer_process.php' method='POST' style='display:inline;'>
                                            <input type='hidden' name='customer_id' value='{$row['customer_id']}'>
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
