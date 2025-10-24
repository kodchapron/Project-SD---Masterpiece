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
            margin-bottom: 1.5rem;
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
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-width: 120px;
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
            margin-top: 0.5rem;
        }

        th, td {
            padding: 0.75rem 1rem;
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
            margin-bottom: 0.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.3rem;
            color: #000000;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #D8B5FF;
            border-radius: 25px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
        }

        .form-group input:focus {
            outline: none;
            border-color: #A0E7E5;
            box-shadow: 0 0 10px rgba(160, 231, 229, 0.3);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 0.5rem;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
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
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(216, 181, 255, 0.4);
        }

        /* Update table action buttons */
        td .btn {
            padding: 8px 20px;
            font-size: 0.9rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        .add-product-card {
            max-width: 800px;
            margin: 0 auto 2rem auto;
        }

        .product-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        /* Make all inputs consistent */
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #D8B5FF;
            border-radius: 25px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #A0E7E5;
            box-shadow: 0 0 10px rgba(160, 231, 229, 0.3);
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
            <h2><i class="fas fa-plus"></i> Add New Product</h2>
            <form action="product_process.php" method="POST" class="product-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Product Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter product name" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <input type="text" id="description" name="description" placeholder="Enter product description">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="cost_price">Cost Price (฿)</label>
                        <input type="number" step="0.01" id="cost_price" name="cost_price" placeholder="0.00" required>
                    </div>
                    <div class="form-group">
                        <label for="selling_price">Selling Price (฿)</label>
                        <input type="number" step="0.01" id="selling_price" name="selling_price" placeholder="0.00" required>
                    </div>
                    <div class="form-group">
                        <label for="stock">Initial Stock</label>
                        <input type="number" id="stock" name="stock" placeholder="0" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="action" value="add" class="btn">
                        <i class="fas fa-plus"></i> Add Product
                    </button>
                    <button type="reset" class="btn">
                        <i class="fas fa-undo"></i> Reset
                    </button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2><i class="fas fa-box"></i> Product Inventory</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Cost Price</th>
                        <th>Selling Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "SELECT * FROM products WHERE is_deleted = 0"; // Exclude soft-deleted products
                        $result = mysqli_query($conn, $query);
                        if ($result) {
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>{$row['product_id']}</td>";
                                echo "<td>{$row['product_name']}</td>";
                                echo "<td>{$row['description']}</td>";
                                echo "<td>฿" . number_format($row['cost_price'], 2) . "</td>";
                                echo "<td>฿" . number_format($row['selling_price'], 2) . "</td>";
                                echo "<td>{$row['amount']}</td>";
                                echo "<td>
                                        <a href='product_edit.php?id={$row['product_id']}' class='btn' style='padding:5px 10px;'>
                                            <i class='fas fa-edit'></i>
                                        </a>
                                        <form action='product_process.php' method='POST' style='display:inline;'>
                                            <input type='hidden' name='id' value='{$row['product_id']}'>
                                            <button type='submit' name='action' value='delete' class='btn' style='padding:5px 10px;'>
                                                <i class='fas fa-trash'></i>
                                            </button>
                                        </form>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7'>Error fetching products: " . mysqli_error($conn) . "</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
<?php
// Close the connection AFTER all database operations are complete
mysqli_close($conn);
?>