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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
            margin: 20px;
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
            margin-bottom: 1rem;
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
            margin: 0.5rem 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            color: #3A3A3A;
            font-weight: 500;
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

        /* Updated Select2 styles to match the screenshot */
        .select2-container {
            width: 100% !important;
            margin-right: 2%;
            display: inline-block;
        }

        .select2-container .select2-selection--single {
            height: 45px;
            padding: 8px 12px;
            border: 2px solid #D8B5FF;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
        }

        .select2-container--classic .select2-selection--single {
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid #D8B5FF;
            border-radius: 25px;
        }

        .select2-container--classic .select2-selection--single .select2-selection__rendered {
            color: #3A3A3A;
            line-height: 28px;
            padding-left: 8px;
        }

        .select2-container--classic .select2-selection--single .select2-selection__arrow {
            height: 41px;
            background: transparent;
            border-left: none;
            border-top-right-radius: 25px;
            border-bottom-right-radius: 25px;
        }

        .select2-container--classic .select2-selection--single .select2-selection__arrow b {
            border-color: #3A3A3A transparent transparent transparent;
        }

        .select2-container--classic.select2-container--open .select2-selection--single .select2-selection__arrow b {
            border-color: transparent transparent #3A3A3A transparent;
        }

        .select2-container--classic .select2-dropdown {
            border: 2px solid #D8B5FF;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .select2-container--classic .select2-results__option--highlighted[aria-selected] {
            background: linear-gradient(45deg, #D8B5FF, #FFC8E2);
            color: #3A3A3A;
        }

        .select2-container--classic .select2-search--dropdown .select2-search__field {
            border: 2px solid #D8B5FF;
            border-radius: 20px;
            padding: 8px 12px;
        }

        .select2-container--classic.select2-container--open .select2-selection--single {
            border: 2px solid #A0E7E5;
            box-shadow: 0 0 10px rgba(160, 231, 229, 0.3);
        }

        .select2-container--classic .select2-selection--single .select2-selection__placeholder {
            color: #757575;
        }

        .order-items {
            margin-top: 1rem;
        }

        #orderTable {
            margin-bottom: 1rem;
        }

        .price-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }

        .remove-item {
            color: #ff4444;
            cursor: pointer;
        }

        /* Standardize all form rows */
        .form-row {
            display: grid;
            gap: 1.5rem;
            margin-bottom: 0.5rem;
        }

        /* First row: Date and PO Reference */
        .form-row:first-child {
            grid-template-columns: 1fr 1fr;
        }

        /* Second row: Customer and Employee */
        .form-row:nth-child(2) {
            grid-template-columns: 1fr 1fr;
        }

        /* Third row: Product and Quantity */
        .form-row:nth-child(3) {
            grid-template-columns: 3fr 1fr;
        }

        /* Fourth row: Add Button */
        .form-row:nth-child(4) {
            grid-template-columns: 1fr;
        }

        /* Standardize all input elements */
        input[type="date"],
        input[type="text"],
        input[type="number"],
        .select2-container .select2-selection--single {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 2px solid #D8B5FF;
            border-radius: 25px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
        }

        /* Add Item button styling */
        #addItem {
            width: 100%;
            height: 45px;
            padding: 0.7rem 1rem;
            margin-top: 0.5rem;
            background: linear-gradient(45deg, #D8B5FF, #FFC8E2);
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            color: #3A3A3A;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        #addItem:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(216, 181, 255, 0.4);
        }

        /* Form group spacing */
        .form-group {
            margin: 0.5rem 0;
        }

        /* Label styling */
        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            color: #3A3A3A;
            font-weight: 500;
        }

        /* Select2 specific adjustments */
        .select2-container {
            width: 100% !important;
        }

        .select2-container .select2-selection--single {
            height: 45px !important;
            padding: 8px 12px !important;
            display: flex;
            align-items: center;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 28px !important;
            padding-left: 8px !important;
        }

        /* Form actions styling */
        .form-actions {
            display: flex;
            gap: 1rem;  /* Add space between buttons */
            margin-top: 1.5rem;  /* Space above the button group */
        }

        .form-actions .btn {
            padding: 0.7rem 1.5rem;  /* Consistent padding */
            min-width: 120px;  /* Minimum width for buttons */
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;  /* Space between icon and text */
        }

        /* Optional: if you want the buttons to take equal space */
        .form-actions .btn {
            flex: 1;  /* Make buttons take equal width */
        }

        #discount-breakdown {
            display: block;
            text-align: center;
            color: #666;
            font-size: 0.9rem;
            padding: 5px;
            border-radius: 10px;
        }

        .hidden-details {
            display: none;
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid #D8B5FF;
            border-radius: 15px;
            padding: 15px;
            margin-top: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .hidden-details h3 {
            font-size: 1.2rem;
            color: #6A0DAD;
            margin-bottom: 10px;
        }

        .hidden-details p, .hidden-details ul {
            font-size: 1rem;
            color: #333;
        }

        .hidden-details ul {
            list-style: none;
            padding-left: 0;
        }

        .hidden-details ul li {
            padding: 5px 0;
            border-bottom: 1px solid #D8B5FF;
        }

        .hidden-details {
            display: none;
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid #D8B5FF;
            border-radius: 15px;
            padding: 15px;
            margin-top: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .hidden-details h3 {
            font-size: 1.2rem;
            color: #6A0DAD;
            margin-bottom: 10px;
        }

        .hidden-details p, .hidden-details ul {
            font-size: 1rem;
            color: #333;
        }

        .hidden-details ul {
            list-style: none;
            padding-left: 0;
        }

        .hidden-details ul li {
            padding: 5px 0;
            border-bottom: 1px solid #D8B5FF;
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
            <h2><i class="fas fa-shopping-cart"></i> Create New Invoice</h2>
            <form action="invoice_process.php" method="POST" class="product-form" id="invoiceForm">
                <!-- First row: Date and Sale Order -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="invoice_date">Invoice Date</label>
                        <input type="date" 
                               id="invoice_date" 
                               name="invoice_date" 
                               required 
                               value="<?php echo date('Y-m-d'); ?>"
                               style="padding: 0.7rem 1rem;">
                    </div>
                    <div class="form-group">
                        <label for="sale_order_id">Sale Order ID</label>
                        <div class="custom-combobox" style="position: relative;">
                            <input type="text" id="sale_order_id" name="sale_order_id" required 
                                placeholder="Enter Sale Order ID" 
                                class="form-control" 
                                autocomplete="off"
                                style="width: 100%; height: 50px; padding: 0.7rem 1rem; 
                                        border: 2px solid #D8B5FF; border-radius: 25px; 
                                        font-size: 1rem; background: rgba(255, 255, 255, 0.9);">
                            <div id="sale_order_suggestions" class="suggestion-dropdown" 
                                style="display: none; position: absolute; width: 100%; 
                                        max-height: 200px; overflow-y: auto; z-index: 1000;
                                        background: white; border: 2px solid #D8B5FF; 
                                        border-radius: 15px; margin-top: 5px;">
                            </div>
                        </div>
                    </div>
                </div>

                <div id="saleOrderDetails" class="hidden-details">
                    <h3>Sale Order Details</h3>
                    <p><strong>Sale Order Date:</strong> <span id="display_sale_order_date"></span></p>
                    <p><strong>Customer ID:</strong> <span id="display_customer_id"></span></p>
                    <p><strong>Employee ID:</strong> <span id="display_employee_id"></span></p>

                    <h3>Order Items</h3>
                    <ul id="order_items_list"></ul>
                </div>

                <div class="form-actions">
                    <button type="submit" name="action" value="create" class="btn">
                        <i class="fas fa-save"></i> Create Invoice
                    </button>
                    <button type="reset" class="btn">
                        <i class="fas fa-undo"></i> Reset
                    </button>
                </div>

                <input type="hidden" name="order_items" id="order_items">
            </form>
        </div>

        <div class="card">
            <h2><i class="fas fa-list"></i> Invoices</h2>
            <table>
                <thead>
                    <tr>
                        <th>Invoice ID</th>
                        <th>Date</th>
                        <th>Sale Order ID</th>
                        <th>Customer</th>
                        <th>Employee</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT 
                    i.invoice_id, 
                    i.invoice_date,
                    s.sale_order_id, 
                    s.po_reference, 
                    e.employee_name, 
                    c.key_contact_name, 
                    COALESCE(order_totals.total_price, 0) AS total_price, 
                    COALESCE(c.membership_level, '') AS membership_level
                    FROM invoices i
                    LEFT JOIN saleorders s ON i.Saleorders_sale_order_id = s.sale_order_id
                    LEFT JOIN employees e ON s.Employees_employee_id = e.employee_id 
                    LEFT JOIN customers c ON s.Customers_customer_id = c.customer_id
                    LEFT JOIN (
                    SELECT o.Saleorders_sale_order_id, SUM(o.quantity * p.selling_price) AS total_price
                    FROM orderdetails o
                    JOIN products p ON o.Products_product_id = p.product_id
                    GROUP BY o.Saleorders_sale_order_id
                    ) AS order_totals ON s.sale_order_id = order_totals.Saleorders_sale_order_id
                    ORDER BY i.invoice_id DESC";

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
                        echo "<td>#{$row['invoice_id']}</td>";
                        echo "<td>" . date('Y-m-d', strtotime($row['invoice_date'])) . "</td>";
                        echo "<td>{$row['sale_order_id']}</td>";
                        echo "<td>{$row['key_contact_name']}</td>";
                        echo "<td>{$row['employee_name']}</td>";
                        echo "<td>฿" . number_format($final_price, 2) . "</td>";
                        echo "<td class='action-buttons' style='white-space: nowrap;'>
                                <a href='invoice_edit.php?id={$row['invoice_id']}' class='btn' style='padding:5px 10px; margin-top: 1rem; margin-right: 5px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px;'>
                                    <i class='fas fa-edit'></i>
                                </a>";
                        if ($row['invoice_id']) {
                            echo "<a href='invoice.php?id={$row['invoice_id']}' class='btn' style='padding:5px 10px; margin-top: 1rem; margin-right: 5px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px;'>
                                    <i class='fas fa-file-invoice'></i>
                                </a>";
                        }
                        echo "<form action='invoice_process.php' method='POST' style='display: inline-block; vertical-align: top; margin: 0;'>
                                <input type='hidden' name='invoice_id' value='{$row['invoice_id']}'>
                                <button type='submit' name='action' value='delete' class='btn' style='padding:5px 10px; margin-top: 1rem; margin-right: 5px; display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border: none; cursor: pointer;'>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $("#sale_order_id").on("input", function () {
        var saleOrderId = $(this).val();

        if (saleOrderId.length > 0) {
            $.ajax({
                url: "get_sale_order.php",
                method: "POST",
                data: { sale_order_id: saleOrderId },
                dataType: "json",
                success: function (response) {
                    if (response.success) {
                        $("#display_sale_order_date").text(response.sale_order_date);
                        $("#display_customer_id").text(response.customer_id);
                        $("#display_employee_id").text(response.employee_id);

                        var itemsHtml = "";
                        response.items.forEach(function (item) {
                            itemsHtml += `<li><strong>${item.product_name}</strong> - Quantity: ${item.quantity}</li>`;
                        });
                        $("#order_items_list").html(itemsHtml);

                        $("#saleOrderDetails").fadeIn(); // Show details
                    } else {
                        $("#saleOrderDetails").fadeOut(); // Hide if no data found
                    }
                },
                error: function () {
                    alert("Error retrieving data.");
                },
            });
        } else {
            $("#saleOrderDetails").fadeOut(); // Hide details if input is empty
        }
    });
});
</script>


</body>
</html>
<?php
mysqli_close($conn);
?>