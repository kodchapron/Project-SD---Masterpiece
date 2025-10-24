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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .chart-container {
            position: relative;
            height: 400px;
            margin: 1rem 0;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 1.5rem 0;
        }

        .summary-item {
            text-align: center;
            padding: 1.5rem;
        }

        .summary-item h3 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            color: #000000;
        }

        .summary-item p {
            color: #666;
            font-size: 1rem;
        }

        .date-filter {
            display: flex;
            gap: 1rem;
            align-items: center;
            justify-content: center;
            margin: 1rem 0;
        }

        .date-filter input {
            padding: 0.5rem;
            border: 2px solid #D8B5FF;
            border-radius: 25px;
            font-size: 0.9rem;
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
        <?php
        // Get date range from URL parameters or use default (last 30 days)
        $end_date = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d');
        $start_date = isset($_GET['start']) ? $_GET['start'] : date('Y-m-d', strtotime('-30 days'));

        // Prepare the date condition for queries
        $date_condition = "WHERE sale_order_date BETWEEN '$start_date' AND '$end_date 23:59:59'";

        // Get summary data
        $summary_query = "
            SELECT 
                COUNT(DISTINCT s.sale_order_id) as total_orders,
                SUM(o.quantity * p.selling_price) as gross_sales,
                SUM(
                    CASE 
                        WHEN (o.quantity * p.selling_price) >= 40000 THEN
                            CASE 
                                WHEN c.membership_level = 'Premium' 
                                THEN (o.quantity * p.selling_price * 0.90 * 0.95) -- 10% volume discount + 5% Premium
                                ELSE (o.quantity * p.selling_price * 0.90) -- 10% volume discount only
                            END
                        ELSE
                            CASE 
                                WHEN c.membership_level = 'Premium' 
                                THEN (o.quantity * p.selling_price * 0.95) -- 5% Premium only
                                ELSE (o.quantity * p.selling_price) -- No discount
                            END
                    END
                ) as net_sales,
                SUM(
                    CASE 
                        WHEN (o.quantity * p.selling_price) >= 40000 THEN
                            CASE 
                                WHEN c.membership_level = 'Premium' 
                                THEN (o.quantity * (p.selling_price * 0.90 * 0.95 - p.cost_price))
                                ELSE (o.quantity * (p.selling_price * 0.90 - p.cost_price))
                            END
                        ELSE
                            CASE 
                                WHEN c.membership_level = 'Premium' 
                                THEN (o.quantity * (p.selling_price * 0.95 - p.cost_price))
                                ELSE (o.quantity * (p.selling_price - p.cost_price))
                            END
                    END
                ) as profit
            FROM saleorders s
            LEFT JOIN orderdetails o ON s.sale_order_id = o.Saleorders_sale_order_id
            LEFT JOIN products p ON o.Products_product_id = p.product_id
            LEFT JOIN customers c ON s.Customers_customer_id = c.customer_id
            $date_condition";
        
        $summary = $conn->query($summary_query)->fetch_assoc();
        ?>

        <div class="dashboard">
            <div class="card">
                <h2><i class="fas fa-calendar"></i> Date Range</h2>
                <div class="date-filter">
                    <input type="date" id="start_date" value="<?php echo $start_date; ?>">
                    <span>to</span>
                    <input type="date" id="end_date" value="<?php echo $end_date; ?>">
                    <button class="btn" onclick="updateDateRange()">Apply</button>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="summary-grid">
            <div class="card summary-item">
                <h3>฿<?php echo number_format($summary['gross_sales'] ?? 0, 2); ?></h3>
                <p>Gross Sales</p>
            </div>
            <div class="card summary-item">
                <h3>฿<?php echo number_format($summary['net_sales'] ?? 0, 2); ?></h3>
                <p>Net Sales</p>
            </div>
            <div class="card summary-item">
                <h3>฿<?php echo number_format($summary['profit'] ?? 0, 2); ?></h3>
                <p>Profit</p>
            </div>
            <div class="card summary-item">
                <h3><?php echo number_format($summary['total_orders'] ?? 0); ?></h3>
                <p>Total Orders</p>
            </div>
        </div>

        <!-- Sales Chart Data -->
        <?php
        $sales_query = "
            SELECT 
                DATE(sale_order_date) as date,
                SUM(o.quantity * p.selling_price) as gross_sales,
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
                ) as net_sales,
                SUM(
                    CASE 
                        WHEN (o.quantity * p.selling_price) >= 40000 THEN
                            CASE 
                                WHEN c.membership_level = 'Premium' 
                                THEN (o.quantity * (p.selling_price * 0.90 * 0.95 - p.cost_price))
                                ELSE (o.quantity * (p.selling_price * 0.90 - p.cost_price))
                            END
                        ELSE
                            CASE 
                                WHEN c.membership_level = 'Premium' 
                                THEN (o.quantity * (p.selling_price * 0.95 - p.cost_price))
                                ELSE (o.quantity * (p.selling_price - p.cost_price))
                            END
                    END
                ) as profit
            FROM saleorders s
            LEFT JOIN orderdetails o ON s.sale_order_id = o.Saleorders_sale_order_id
            LEFT JOIN products p ON o.Products_product_id = p.product_id
            LEFT JOIN customers c ON s.Customers_customer_id = c.customer_id
            $date_condition
            GROUP BY DATE(sale_order_date)
            ORDER BY date ASC";
        
        $sales_data = $conn->query($sales_query);
        ?>

        <!-- Sales Chart -->
        <div class="card">
            <h2><i class="fas fa-chart-line"></i> Sales Trend</h2>
            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <script>
            // Initialize sales chart
            new Chart(document.getElementById('salesChart'), {
                type: 'line',
                data: {
                    labels: [<?php 
                        $dates = [];
                        $gross = [];
                        $net = [];
                        $profits = [];
                        while($row = $sales_data->fetch_assoc()) {
                            $dates[] = "'" . date('M d', strtotime($row['date'])) . "'";
                            $gross[] = $row['gross_sales'] ?? 0;
                            $net[] = $row['net_sales'] ?? 0;
                            $profits[] = $row['profit'] ?? 0;
                        }
                        echo implode(',', $dates);
                    ?>],
                    datasets: [{
                        label: 'Gross Sales',
                        data: [<?php echo implode(',', $gross); ?>],
                        borderColor: '#D8B5FF',
                        tension: 0.3,
                        fill: false
                    }, {
                        label: 'Net Sales',
                        data: [<?php echo implode(',', $net); ?>],
                        borderColor: '#A0E7E5',
                        tension: 0.3,
                        fill: false
                    }, {
                        label: 'Profit',
                        data: [<?php echo implode(',', $profits); ?>],
                        borderColor: '#FFD166',
                        tension: 0.3,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '฿' + value.toLocaleString();
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ฿' + 
                                           context.parsed.y.toLocaleString(undefined, {
                                               minimumFractionDigits: 2,
                                               maximumFractionDigits: 2
                                           });
                                }
                            }
                        }
                    }
                }
            });

            // Function to update date range
            function updateDateRange() {
                const startDate = document.getElementById('start_date').value;
                const endDate = document.getElementById('end_date').value;
                if (startDate && endDate) {
                    window.location.href = `report.php?start=${startDate}&end=${endDate}`;
                }
            }
        </script>
    </main>
</body>
</html>
