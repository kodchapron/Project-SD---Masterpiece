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
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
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
            padding: 12px 30px;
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

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #000000;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #D8B5FF;
            border-radius: 25px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #A0E7E5;
            box-shadow: 0 0 10px rgba(160, 231, 229, 0.3);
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
        <div class="dashboard">
            <div class="card">
                <h2><i class="fas fa-shopping-cart"></i> Quick Actions</h2>
                <button class="btn" style="margin-right: 0.5rem" onclick="window.location.href='sale.php'">New Sale</button>
                <button class="btn" onclick="window.location.href='product.php'">Add Product</button>
            </div>
            <div class="card">
                <h2><i class="fas fa-chart-line"></i> Sales Overview</h2>
                <?php
                    // Get today's sales
                    $today_query = "
                        SELECT 
                            SUM(
                                CASE 
                                    WHEN (o.quantity * p.selling_price) >= 40000 THEN
                                        CASE 
                                            WHEN c.membership_level = 'Premium' 
                                            THEN (o.quantity * p.selling_price * 0.90 * 0.95)
                                            ELSE (o.quantity * p.selling_price * 0.90)
                                        END
                                    ELSE
                                        CASE 
                                            WHEN c.membership_level = 'Premium' 
                                            THEN (o.quantity * p.selling_price * 0.95)
                                            ELSE (o.quantity * p.selling_price)
                                        END
                                END
                            ) as today_sales
                        FROM saleorders s
                        LEFT JOIN orderdetails o ON s.sale_order_id = o.Saleorders_sale_order_id
                        LEFT JOIN products p ON o.Products_product_id = p.product_id
                        LEFT JOIN customers c ON s.Customers_customer_id = c.customer_id
                        WHERE DATE(s.sale_order_date) = CURDATE()";
                    
                    // Get monthly sales
                    $monthly_query = "
                        SELECT 
                            SUM(
                                CASE 
                                    WHEN c.membership_level = 'Premium' 
                                    THEN (o.quantity * p.selling_price * 0.90 * 0.95)
                                    ELSE (o.quantity * p.selling_price * 0.90)
                                END
                            ) as monthly_sales
                        FROM saleorders s
                        LEFT JOIN orderdetails o ON s.sale_order_id = o.Saleorders_sale_order_id
                        LEFT JOIN products p ON o.Products_product_id = p.product_id
                        LEFT JOIN customers c ON s.Customers_customer_id = c.customer_id
                        WHERE MONTH(s.sale_order_date) = MONTH(CURDATE())
                        AND YEAR(s.sale_order_date) = YEAR(CURDATE())";

                    $today_result = mysqli_query($conn, $today_query);
                    $monthly_result = mysqli_query($conn, $monthly_query);
                    
                    $today_sales = mysqli_fetch_assoc($today_result)['today_sales'] ?? 0;
                    $monthly_sales = mysqli_fetch_assoc($monthly_result)['monthly_sales'] ?? 0;
                ?>
                <p>Today's Sales: ฿<?php echo number_format($today_sales, 2); ?></p>
                <p>Monthly Sales: ฿<?php echo number_format($monthly_sales, 2); ?></p>
            </div>
            <div class="card">
                <h2><i class="fas fa-box"></i> Inventory Alert</h2>
                <?php
                    // Count products with low stock (less than 5)
                    $low_stock_query = "SELECT COUNT(*) as low_stock FROM products WHERE amount > 0 AND amount <= 5";
                    $low_stock_result = mysqli_query($conn, $low_stock_query);
                    $low_stock_count = mysqli_fetch_assoc($low_stock_result)['low_stock'];

                    // Count products out of stock
                    $out_stock_query = "SELECT COUNT(*) as out_stock FROM products WHERE amount = 0";
                    $out_stock_result = mysqli_query($conn, $out_stock_query);
                    $out_stock_count = mysqli_fetch_assoc($out_stock_result)['out_stock'];
                ?>
                <p>Low Stock Items: <?php echo $low_stock_count; ?></p>
                <p>Out of Stock: <?php echo $out_stock_count; ?></p>
            </div>
        </div>

        <div class="card">
            <h2><i class="fas fa-list"></i> Recent Sales</h2>
            <table>
                <thead>
                    <tr>
                        <th>Sale Order ID</th>
                        <th>Date</th>
                        <th>PO Reference</th>
                        <th>Customer</th>
                        <th>Employee</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT s.sale_order_id, s.po_reference, 
                    COALESCE(e.employee_name, 'Deleted Employee') AS employee_name, 
                    s.sale_order_date, 
                    c.key_contact_name, 
                    SUM(o.quantity * p.selling_price) as total_price, 
                    c.membership_level, 
                    i.invoice_id 
                    FROM saleorders s
                    LEFT JOIN employees e ON s.Employees_employee_id = e.employee_id 
                    LEFT JOIN orderdetails o ON s.sale_order_id = o.Saleorders_sale_order_id
                    LEFT JOIN products p ON o.Products_product_id = p.product_id
                    LEFT JOIN customers c ON s.Customers_customer_id = c.customer_id
                    LEFT JOIN invoices i ON s.sale_order_id = i.Saleorders_sale_order_id
                    GROUP BY s.sale_order_id, s.po_reference, employee_name, s.sale_order_date, 
                    c.membership_level, c.key_contact_name, i.invoice_id
                    ORDER BY s.sale_order_id DESC";

                    $result = mysqli_query($conn, $query);
                    while($row = mysqli_fetch_assoc($result)) {
                        
                        $total_price = $row['total_price'] ?? 0;
                        
                        // Calculate discounts based on total price
                        $initial_discount = 0;
                        if ($total_price >= 40000) {
                            $initial_discount = $total_price * 0.10; // 10% discount for purchases >= 40000
                        }
                        $total_discount = $initial_discount;

                        // Add premium discount if applicable
                        if (isset($row['membership_level']) && $row['membership_level'] === 'Premium') {
                            $premium_discount = ($total_price - $initial_discount) * 0.05;
                            $total_discount += $premium_discount;
                        }
                        
                        $final_price = $total_price - $total_discount;
                        
                        echo "<tr>";
                        echo "<td>#{$row['sale_order_id']}</td>";
                        echo "<td>" . date('Y-m-d', strtotime($row['sale_order_date'])) . "</td>";
                        echo "<td>{$row['po_reference']}</td>";
                        echo "<td>{$row['key_contact_name']}</td>";
                        echo "<td>{$row['employee_name']}</td>";
                        echo "<td>฿" . number_format($final_price, 2) . "</td>";
                        echo "<td class='action-buttons' style='white-space: nowrap; vertical-align: middle;'>
                                <a href='sale_edit.php?id={$row['sale_order_id']}' class='btn' style='padding:5px 10px; margin-right: 5px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; vertical-align: middle;'>
                                    <i class='fas fa-edit'></i>
                                </a>";
                        if ($row['sale_order_id']) {
                            echo "<a href='saleorder.php?id={$row['sale_order_id']}' class='btn' style='padding:5px 10px; margin-right: 5px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; vertical-align: middle;'>
                                    <i class='fas fa-file-invoice'></i>
                                </a>";
                        }
                        echo "<form action='sale_process.php' method='POST' style='display: inline-block; vertical-align: middle; margin: 0;'>
                                <input type='hidden' name='sale_order_id' value='{$row['sale_order_id']}'>
                                <button type='submit' name='action' value='delete' class='btn' style='padding:5px 10px; margin-right: 5px; display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border: none; cursor: pointer; vertical-align: middle;'>
                                    <i class='fas fa-trash'></i>
                                </button>
                            </form>
                        </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
