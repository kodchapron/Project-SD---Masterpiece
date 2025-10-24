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
            height: 51px;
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
            <h2><i class="fas fa-shopping-cart"></i> Create New Sale</h2>
            <form action="sale_process.php" method="POST" class="product-form" id="saleForm">
                <!-- First row: Date and PO Reference -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="sale_date">Sale Date</label>
                        <input type="date" 
                               id="sale_date" 
                               name="sale_date" 
                               required 
                               value="<?php echo date('Y-m-d'); ?>"
                               style="padding: 0.7rem 1rem;">
                    </div>
                    <div class="form-group">
                        <label for="po_reference">PO Reference</label>
                        <input type="text" 
                               id="po_reference" 
                               name="po_reference" 
                               placeholder="Enter PO Reference"
                               style="padding: 0.7rem 1rem;">
                    </div>
                </div>

                <!-- Second row: Customer and Employee -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="customer_id">Customer</label>
                        <select id="customer_id" name="customer_id" required class="select2">
                            <option value="">Select Customer</option>
                            <?php
                            $query = "SELECT * FROM customers WHERE is_deleted = 0"; // Exclude soft-deleted products
                            $result = mysqli_query($conn, $query);
                            while($row = mysqli_fetch_assoc($result)) {
                                // Add both ID and name for searchable content
                                $searchText = $row['customer_id'] . ' - ' . $row['key_contact_name'];
                                echo "<option value='{$row['customer_id']}'>{$searchText}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="employee_id">Employee</label>
                        <select id="employee_id" name="employee_id" required class="select2">
                            <option value="">Select Employee</option>
                            <?php
                            $query = "SELECT * FROM employees WHERE is_deleted = 0"; // Exclude soft-deleted employees
                            $result = mysqli_query($conn, $query);
                            while($row = mysqli_fetch_assoc($result)) {
                                // Add both ID and name for searchable content
                                $searchText = $row['employee_id'] . ' - ' . $row['employee_name'];
                                echo "<option value='{$row['employee_id']}'>{$searchText}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <!-- Third row: Product and Quantity -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="product_id">Product</label>
                        <select id="product_id" class="select2">
                            <option value="">Select Product</option>
                            <?php
                            $result = $conn->query("SELECT * FROM products WHERE is_deleted = 0 AND amount > 0;");
                            while($row = $result->fetch_assoc()) {
                                echo "<option value='{$row['product_id']}' data-price='{$row['selling_price']}' data-stock='{$row['amount']}'>{$row['product_name']} (Stock: {$row['amount']})</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" id="quantity" min="1" value="1">
                    </div>
                </div>

                <!-- Fourth row: Add Button -->
                <div class="form-row">
                    <div class="form-group">
                        <button type="button" class="btn" id="addItem">
                            <i class="fas fa-plus"></i> Add Item
                        </button>
                    </div>
                </div>

                <div class="order-items">
                    <table id="orderTable">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Items will be inserted here dynamically -->
                        </tbody>
                    </table>
                </div>

                <div class="price-summary">
                    <div class="form-group">
                        <label for="total_amount">Total Amount</label>
                        <input type="number" id="total_amount" name="total_amount" readonly>
                    </div>
                    <div class="form-group">
                        <label for="discount">Total Discount</label>
                        <input type="number" id="discount" name="discount" readonly>
                        <small id="discount-breakdown"></small>
                    </div>
                    <div class="form-group">
                        <label for="final_price">Final Price</label>
                        <input type="number" id="final_price" name="final_price" readonly>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="action" value="create" class="btn">
                        <i class="fas fa-save"></i> Create Sale
                    </button>
                    <button type="reset" class="btn">
                        <i class="fas fa-undo"></i> Reset
                    </button>
                </div>

                <input type="hidden" name="order_items" id="order_items">
            </form>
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
                        echo "<td class='action-buttons' style='white-space: nowrap;'>
                                <a href='sale_edit.php?id={$row['sale_order_id']}' class='btn' style='padding:5px 10px; margin-top: 1rem; margin-right: 5px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px;'>
                                    <i class='fas fa-edit'></i>
                                </a>";
                        if ($row['sale_order_id']) {
                            echo "<a href='saleorder.php?id={$row['sale_order_id']}' class='btn' style='padding:5px 10px; margin-top: 1rem; margin-right: 5px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px;'>
                                    <i class='fas fa-file-invoice'></i>
                                </a>";
                        }
                        echo "<form action='sale_process.php' method='POST' style='display: inline-block; vertical-align: top; margin: 0;'>
                                <input type='hidden' name='sale_order_id' value='{$row['sale_order_id']}'>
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

    <script>
    // Initialize orderItems array
    let orderItems = [];

    // Add item button click handler
    $('#addItem').click(function () {
        const productId = $('#product_id').val();
        const productSelect = $('#product_id')[0].selectedOptions[0];
        const quantity = parseInt($('#quantity').val());
        const price = parseFloat($(productSelect).data('price')); // Ensure this is correctly set
        const productName = productSelect.text;

        if (!productId || quantity <= 0 || isNaN(price)) {
            alert('Please select a valid product and quantity.');
            return;
        }

        // Add item to array
        orderItems.push({
            product_id: productId,
            product_name: productName,
            quantity: quantity,
            price: price,
            total: price * quantity
        });

        console.log("🔹 Added item:", orderItems); // Debugging step

        // Update order table and totals
        updateOrderTable();
        calculateTotals();
    });

    // Function to update order table
    function updateOrderTable() {
        let html = '';
        let grandTotal = 0;

        orderItems.forEach((item, index) => {
            const total = item.quantity * item.price;
            grandTotal += total;

            html += `<tr>
                <td>${item.product_name}</td>
                <td>${item.quantity}</td>
                <td>฿${item.price.toFixed(2)}</td>
                <td>฿${total.toFixed(2)}</td>
                <td>
                    <button type="button" class="btn" onclick="removeItem(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>`;
        });

        // Update table body
        $('#orderTable tbody').html(html);

        // Update hidden input with order items
        $('#order_items').val(JSON.stringify(orderItems));

        console.log("🔹 Updated Table & Grand Total:", grandTotal); // Debugging
    }

    // Function to remove item
    function removeItem(index) {
        orderItems.splice(index, 1);
        updateOrderTable();
        calculateTotals();
    }

    // Function to calculate totals and discounts
    function calculateTotals() {
        console.log("🔹 Running calculateTotals()");

        let grandTotal = orderItems.reduce((sum, item) => sum + item.total, 0);

        console.log("🔹 Grand Total before discount:", grandTotal); // Debugging

        $('#total_amount').val(grandTotal.toFixed(2));

        if (grandTotal === 0) {
            $('#total_amount, #discount, #final_price').val('');
            $('#discount-breakdown').html('');
            return;
        }

        const customerId = $('#customer_id').val();

        if (customerId) {
            $.ajax({
                url: 'get_customer_level.php',
                type: 'POST',
                data: { customer_id: customerId },
                dataType: 'json',
                success: function (response) {
                    console.log("🔹 Customer Response:", response); // Debugging step

                    let initialDiscount = (grandTotal >= 40000) ? grandTotal * 0.10 : 0;
                    let totalDiscount = initialDiscount;
                    let discountBreakdown = '';

                    if (initialDiscount > 0) {
                        discountBreakdown += `Purchase Discount (10%): ฿${initialDiscount.toFixed(2)}<br>`;
                    }

                    if (response.membership_level === 'Premium') {
                        const premiumDiscount = (grandTotal - initialDiscount) * 0.05;
                        totalDiscount += premiumDiscount;
                        discountBreakdown += `Premium Discount (5%): ฿${premiumDiscount.toFixed(2)}`;
                    }

                    const finalPrice = grandTotal - totalDiscount;

                    console.log("🔹 Total Discount:", totalDiscount);
                    console.log("🔹 Final Price:", finalPrice);

                    $('#discount').val(totalDiscount.toFixed(2));
                    $('#final_price').val(finalPrice.toFixed(2));
                    $('#discount-breakdown').html(discountBreakdown);
                },
                error: function (xhr, status, error) {
                    console.error("❌ Error fetching customer level:", error);
                }
            });
        } else {
            let initialDiscount = (grandTotal >= 40000) ? grandTotal * 0.10 : 0;
            let finalPrice = grandTotal - initialDiscount;

            console.log("🔹 No customer selected - Final Price:", finalPrice);

            $('#discount').val(initialDiscount.toFixed(2));
            $('#final_price').val(finalPrice.toFixed(2));
            $('#discount-breakdown').html(initialDiscount > 0 ? `Purchase Discount (10%): ฿${initialDiscount.toFixed(2)}` : '');
        }
    }

    // Call calculateTotals when items are added or removed
    $('#addItem').click(function () {
        calculateTotals();
    });

    // Ensure removeItem is working correctly
    function removeItem(index) {
        orderItems.splice(index, 1);
        updateOrderTable();
        calculateTotals();
    }

    // Recalculate when customer changes
    $('#customer_id').change(function () {
        calculateTotals();
    });

    // Initialize Select2
    $(document).ready(function () {
        $('#customer_id').select2({
            placeholder: "Search by ID or name...",
            allowClear: true,
            width: '100%'
        });

        $('#employee_id').select2({
            placeholder: "Search by ID or name...",
            allowClear: true,
            width: '100%'
        });
    });

    </script>

</body>
</html>
<?php
mysqli_close($conn);
?>