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

// Get invoice ID from URL
$invoice_id = isset($_GET['id']) ? $_GET['id'] : null;

$query = "SELECT i.*, s.*, e.employee_name, c.key_contact_name, c.address, c.membership_level
          FROM invoices i
          LEFT JOIN saleorders s ON i.Saleorders_sale_order_id = s.sale_order_id
          LEFT JOIN employees e ON s.Employees_employee_id = e.employee_id
          LEFT JOIN customers c ON s.Customers_customer_id = c.customer_id
          WHERE i.invoice_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $invoice_id);
$stmt->execute();
$result = $stmt->get_result();
$invoice = $result->fetch_assoc();

// Fetch invoice details
$query = "SELECT od.*, p.product_name, p.selling_price, s.sale_order_id
          FROM orderdetails od
          JOIN invoices i ON i.Saleorders_sale_order_id = od.Saleorders_sale_order_id
          JOIN saleorders s ON s.sale_order_id = od.Saleorders_sale_order_id
          JOIN products p ON od.Products_product_id = p.product_id
          WHERE i.invoice_id = ?;";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $invoice_id);
$stmt->execute();
$order_details = $stmt->get_result();

if (!$invoice) {
    header("Location: total_invoice.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Invoice - Audible</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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

        .card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .card h2 {
            color: #000000;
            margin-bottom: 1.5rem;
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* Ensures two equal columns */
            gap: 1.5rem;
        }

        .form-row:first-child {
            grid-template-columns: 1fr 1fr;
        }

        .form-row:nth-child(2) {
            grid-template-columns: 1fr 1fr;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #3A3A3A;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 2px solid #D8B5FF;
            border-radius: 25px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #A0E7E5;
            box-shadow: 0 0 10px rgba(160, 231, 229, 0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
            background: rgba(255, 255, 255, 0.8);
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
            font-weight: 600;
        }

        .btn {
            background: linear-gradient(45deg, #D8B5FF, #FFC8E2);
            color: #3A3A3A;
            padding: 0.7rem 1.5rem;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(216, 181, 255, 0.4);
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
        }

        /* Select2 Styling */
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

        .select2-container--classic .select2-selection--single .select2-selection__arrow b {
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

        .price-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 1rem;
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

        .form-group textarea {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 2px solid #D8B5FF;
            border-radius: 25px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
            resize: vertical;
            min-height: 120px; /* Adjust height */
        }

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
            <h2><i class="fas fa-edit"></i> Edit Invoice #<?php echo $invoice_id; ?></h2>
            <form action="invoice_process.php" method="POST" id="invoiceForm">
                <input type="hidden" name="invoice_id" value="<?php echo $invoice_id; ?>">
                <input type="hidden" name="order_items" id="order_items">
                
                <!-- First row: Date and PO Reference -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="invoice_date">Invoice Date</label>
                        <input type="date" 
                               id="invoice_date" 
                               name="invoice_date" 
                               required 
                               value="<?php echo date('Y-m-d', strtotime($invoice['invoice_date'])); ?>">
                    </div>
                    <div class="form-group">
                        <label for="po_reference">PO Reference</label>
                        <input type="text" 
                               id="po_reference" 
                               name="po_reference" 
                               value="<?php echo htmlspecialchars($invoice['po_reference']); ?>">
                    </div>
                </div>

                <!-- Customer and Employee -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="sale_order_id">Sale Order ID</label>
                            <input type="text" 
                                id="sale_order_id" 
                                name="sale_order_id" 
                                value="<?php echo htmlspecialchars($invoice['sale_order_id']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="customer_id">Customer</label>
                        <select id="customer_id" name="customer_id" required class="select2">
                            <?php
                            $query = "SELECT * FROM customers WHERE customer_id IS NOT NULL";
                            $result = mysqli_query($conn, $query);
                            while($row = mysqli_fetch_assoc($result)) {
                                $selected = ($row['customer_id'] == $invoice['Customers_customer_id']) ? 'selected' : '';
                                echo "<option value='{$row['customer_id']}' {$selected}>{$row['key_contact_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="4"><?php echo htmlspecialchars($invoice['address']); ?></textarea>
                    </div>
   
                    <div class="form-group">
                        <label for="employee_id">Employee</label>
                        <select id="employee_id" name="employee_id" required class="select2">
                            <?php
                            $result = $conn->query("SELECT * FROM employees WHERE employee_id IS NOT NULL");
                            while($row = $result->fetch_assoc()) {
                                $selected = ($row['employee_id'] == $invoice['Employees_employee_id']) ? 'selected' : '';
                                echo "<option value='{$row['employee_id']}' {$selected}>{$row['employee_name']} ({$row['position']})</option>";
                            }
                            ?>
                        </select>
                    </div>

                <!-- Order Details Table -->
                <!-- <h3 style="margin-top: 2rem;">Order Details</h3>
                <div class="form-row" style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1.5rem; margin-bottom: 1rem;">
                    <div class="form-group">
                        <label for="product_id">Product</label>
                        <select id="product_id" class="select2" style="width: 100%;">
                            #<?php
                            #$query = "SELECT * FROM products";
                            #$result = mysqli_query($conn, $query);
                            #while($row = mysqli_fetch_assoc($result)) {
                            #    echo "<option value='{$row['product_id']}' data-price='{$row['selling_price']}' data-stock='{$row['amount']}'>{$row['product_name']} (Stock: {$row['amount']})</option>";
                            #}
                            #?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <div style="height: 50px; display: flex; align-items: center;">
                            <input type="number" 
                                   id="quantity" 
                                   min="1" 
                                   value="1" 
                                   style="width: 100%; height: 100%; padding: 8px 12px; border: 2px solid #D8B5FF; border-radius: 25px; background: rgba(255, 255, 255, 0.9);">
                        </div>
                    </div>
                    <div class="form-group" style="display: flex; flex-direction: column; justify-content: flex-end;">
                        <button type="button" 
                                id="addItem" 
                                class="btn" 
                                style="width: 100%; height: 50px; padding: 8px 12px; margin: 0; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                            <i class="fas fa-plus"></i> Add Item
                        </button>
                    </div>
                </div> -->

                <table id="orderTable">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                            <!-- <th>Actions</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = 0;
                        while($detail = $order_details->fetch_assoc()) {
                            $subtotal = $detail['quantity'] * $detail['selling_price'];
                            $total += $subtotal;
                            echo "<tr data-product-id='{$detail['Products_product_id']}' 
                                     data-quantity='{$detail['quantity']}' 
                                     data-price='{$detail['selling_price']}'>";
                            echo "<td>{$detail['product_name']}</td>";
                            echo "<td>
                                    <input type='number' 
                                           min='1' 
                                           value='{$detail['quantity']}' 
                                           style='width: 70px; padding: 5px; border: 2px solid #D8B5FF; border-radius: 25px; background: rgba(255, 255, 255, 0.9);' 
                                           onchange='updateQuantityAndPrice(this, {$detail['Products_product_id']}, {$detail['selling_price']})'>
                                  </td>";
                            echo "<td>฿" . number_format($detail['selling_price'], 2) . "</td>";
                            echo "<td class='subtotal'>฿" . number_format($subtotal, 2) . "</td>";
                            #echo "<td>
                            #        <button type='button' 
                            #                class='btn remove-item' 
                            #                onclick='removeOrderDetail({$detail['Products_product_id']}, this)' 
                            #                style='padding:5px 10px; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;'>
                            #            <i class='fas fa-trash'></i>
                            #        </button>
                            #      </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                    <tfoot style="border-top: 1px solid #D8B5FF;">
                        <tr>
                            <td colspan="3" style="text-align: right; border: none; padding: 0.5rem;"><strong>Total Amount:&nbsp;</strong></td>
                            <td colspan="2" style="font-weight: 500; border: none; text-align: right; padding: 0.5rem;">
                                ฿<span id="total_amount">0.00</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" style="text-align: right; border: none; padding: 0.5rem;"><strong>Total Discount:&nbsp;</strong></td>
                            <td colspan="2" style="border: none; text-align: right; padding: 0.5rem;">
                                <small id="discount-breakdown" style="display: block; text-align: right; color: #666; font-size: 0.9rem; padding-top: 5px;"></small>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" style="text-align: right; border: none; padding: 0.5rem;"><strong>Final Price:&nbsp;</strong></td>
                            <td colspan="2" style="font-weight: 500; border: none; text-align: right; padding: 0.5rem;">
                                ฿<span id="final_price">0.00</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="border: none; padding-top: 20px;">
                                <div style="display: flex; justify-content: flex-end; gap: 1rem;">
                                    <button type="submit" name="action" value="update" class="btn" style="background: linear-gradient(45deg, #D8B5FF, #FFC8E2); padding: 0.7rem 1.5rem; border-radius: 25px; border: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                                        <i class="fas fa-save"></i> Update Sale Order
                                    </button>
                                    <a href="total_invoice.php" class="btn" style="background: linear-gradient(45deg, #D8B5FF, #FFC8E2); padding: 0.7rem 1.5rem; border-radius: 25px; border: none; display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none; color: #3A3A3A;">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                </div>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </form>
        </div>
    </main>

    <script>
        // Initialize orderItems array with existing items
        let orderItems = [];
        
        // Load existing items from the table
        $('#orderTable tbody tr').each(function() {
            const productId = $(this).data('product-id');
            const quantity = parseInt($(this).data('quantity'));
            const productName = $(this).find('td:first').text();
            const price = parseFloat($(this).data('price'));
            
            orderItems.push({
                product_id: productId,
                product_name: productName,
                quantity: quantity,
                price: price,
                total: price * quantity
            });
        });

        // Function to update quantity and stock
        window.updateQuantity = function(productId, newQuantity) {
            const row = $(`tr[data-product-id="${productId}"]`);
            const oldQuantity = parseInt(row.data('quantity'));
            const stockChange = oldQuantity - newQuantity;

            $.ajax({
                url: 'update_stock.php',
                type: 'POST',
                data: {
                    product_id: productId,
                    stock_change: stockChange,
                    invoice_id: <?php echo $invoice_id; ?>
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Update orderItems array
                        const index = orderItems.findIndex(item => item.product_id == productId);
                        if (index !== -1) {
                            orderItems[index].quantity = newQuantity;
                            orderItems[index].total = orderItems[index].price * newQuantity;
                        }
                        
                        // Update row data attribute
                        row.data('quantity', newQuantity);
                        
                        // Update display
                        const total = orderItems[index].price * newQuantity;
                        row.find('td:nth-child(4)').text('฿' + total.toFixed(2));
                        
                        // Update totals
                        calculateTotals();
                    } else {
                        alert('Failed to update stock. Please try again.');
                        row.find('input[type="number"]').val(oldQuantity);
                    }
                }
            });
        };

        // Function to remove orderdetail
        function removeOrderDetail(productId, button) {
            const row = $(button).closest('tr');
            const quantity = parseInt(row.data('quantity'));

            $.ajax({
                url: 'remove_orderdetail.php',
                type: 'POST',
                data: {
                    product_id: productId,
                    invoice_id: <?php echo $invoice_id; ?>,
                    quantity: quantity
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Remove the row from the table
                        row.remove();
                        
                        // Update stock in dropdown
                        const option = $(`#product_id option[value='${productId}']`);
                        const currentStock = parseInt(option.data('stock'));
                        const newStock = currentStock + quantity;
                        option.data('stock', newStock);
                        const productName = option.text().split(' (Stock:')[0];
                        option.text(`${productName} (Stock: ${newStock})`);
                        
                        // Calculate total amount
                        let totalAmount = 0;
                        $('#orderTable tbody tr').each(function() {
                            const rowSubtotal = parseFloat($(this).find('.subtotal').text().replace('฿', '').replace(',', ''));
                            totalAmount += rowSubtotal;
                        });

                        // Update total amount display
                        $('#total_amount').text(totalAmount.toFixed(2));

                        // Update hidden input with current invoice items
                        updateOrderItemsInput();

                        // Recalculate discounts
                        calculateTotals();
                    } else {
                        alert('Failed to remove item: ' + response.error);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Failed to remove item. Please try again.');
                    console.error('Error:', error);
                }
            });
        }

        // Function to update hidden input with current invoice items
        function updateOrderItemsInput() {
            const orderItems = [];
            $('#orderTable tbody tr').each(function() {
                const row = $(this);
                orderItems.push({
                    product_id: row.data('product-id'),
                    quantity: parseInt(row.find('input[type="number"]').val())
                });
            });
            $('#order_items').val(JSON.stringify(orderItems));
        }

        // Function to calculate totals
        function calculateTotals() {
            let totalAmount = 0;
            
            // Calculate total from all items in the table
            $('#orderTable tbody tr').each(function() {
                const quantity = parseInt($(this).find('input[type="number"]').val());
                const price = parseFloat($(this).data('price'));
                if (!isNaN(quantity) && !isNaN(price)) {
                    totalAmount += quantity * price;
                }
            });

            // Update total amount display
            $('#total_amount').text(totalAmount.toFixed(2));

            // Get customer membership level and calculate discounts
            const customerId = $('#customer_id').val();
            if (customerId) {
                $.ajax({
                    url: 'get_customer_level.php',
                    type: 'POST',
                    data: { 
                        customer_id: customerId,
                        total_amount: totalAmount 
                    },
                    dataType: 'json',
                    success: function(response) {
                        let totalDiscount = 0;
                        let discountBreakdown = '';
                        let remainingAmount = totalAmount;

                        // Volume discount (≥40000)
                        if (totalAmount >= 40000) {
                            const volumeDiscount = totalAmount * 0.10;
                            totalDiscount += volumeDiscount;
                            discountBreakdown += `Volume Discount (10%): ฿${volumeDiscount.toFixed(2)}`;
                            remainingAmount = totalAmount - volumeDiscount;
                        }

                        // Premium member discount
                        if (response.membership_level === 'Premium') {
                            const premiumDiscount = remainingAmount * 0.05;
                            totalDiscount += premiumDiscount;
                            discountBreakdown += (discountBreakdown ? '<br>' : '') + 
                                `Premium Discount (5%): ฿${premiumDiscount.toFixed(2)}`;
                            remainingAmount -= premiumDiscount;
                        }

                        // If no discounts apply
                        if (!discountBreakdown) {
                            discountBreakdown = 'No discounts apply';
                        }

                        // Update all displays
                        $('#discount').text(totalDiscount.toFixed(2));
                        $('#final_price').text(remainingAmount.toFixed(2));
                        $('#discount-breakdown').html(discountBreakdown);
                    }
                });
            }
        }

        // Call calculateTotals when quantity changes
        $(document).on('change', 'input[type="number"]', function() {
            calculateTotals();
        });

        // Call calculateTotals when a row is removed
        $(document).on('click', '.remove-item', function() {
            calculateTotals();
        });

        // Call calculateTotals when customer changes
        $('#customer_id').change(function() {
            calculateTotals();
        });

        // Initial calculation on page load
        $(document).ready(function() {
            calculateTotals();
        });

        // Function to update quantity and price
        function updateQuantityAndPrice(input, productId, price) {
            const newQuantity = parseInt(input.value);
            const row = $(input).closest('tr');
            const oldQuantity = parseInt(row.data('quantity'));

            if (isNaN(newQuantity) || newQuantity < 1) {
                alert('Please enter a valid quantity');
                input.value = oldQuantity;
                return;
            }

            // Calculate new subtotal
            const subtotal = newQuantity * price;
            
            // Update the subtotal display in the row
            row.find('.subtotal').text('฿' + subtotal.toFixed(2));
            
            // Update row data attribute
            row.data('quantity', newQuantity);

            // Call updateQuantity for stock management
            updateQuantity(productId, newQuantity);

            // Update hidden input with current invoice items
            updateOrderItemsInput();
        }

        // Add item button click handler
        $('#addItem').click(function() {
            const productId = $('#product_id').val();
            const productSelect = $('#product_id')[0].selectedOptions[0];
            const quantity = parseInt($('#quantity').val());
            const productName = productSelect.text.split(' (Stock:')[0];
            const price = parseFloat($(productSelect).data('price'));
            const stock = parseInt($(productSelect).data('stock'));
            
            if (!productId || quantity <= 0) {
                alert('Please select a product and enter a valid quantity');
                return;
            }

            if (quantity > stock) {
                alert('Not enough stock available');
                return;
            }

            $.ajax({
                url: 'add_orderdetail.php',
                type: 'POST',
                data: {
                    product_id: productId,
                    invoice_id: <?php echo $invoice_id; ?>,
                    quantity: quantity,
                    price: price
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Add new row to table
                        const subtotal = price * quantity;
                        const newRow = `
                            <tr data-product-id="${productId}" data-quantity="${quantity}" data-price="${price}">
                                <td>${productName}</td>
                                <td>
                                    <input type="number" 
                                           min="1" 
                                           value="${quantity}" 
                                           style="width: 70px; padding: 5px; border: 2px solid #D8B5FF; border-radius: 25px; background: rgba(255, 255, 255, 0.9);" 
                                           onchange="updateQuantityAndPrice(this, ${productId}, ${price})">
                                </td>
                                <td>฿${price.toFixed(2)}</td>
                                <td class="subtotal">฿${subtotal.toFixed(2)}</td>
                                <td>
                                    <button type="button" 
                                            class="btn remove-item" 
                                            onclick="removeOrderDetail(${productId}, this)" 
                                            style="padding:5px 10px; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        $('#orderTable tbody').append(newRow);

                        // Update stock in dropdown
                        const newStock = stock - quantity;
                        $(productSelect).data('stock', newStock);
                        $(productSelect).text(`${productName} (Stock: ${newStock})`);

                        // Reset quantity input
                        $('#quantity').val(1);

                        // Recalculate totals
                        calculateTotals();
                    } else {
                        alert('Failed to add item: ' + response.error);
                    }
                },
                error: function() {
                    alert('Failed to add item. Please try again.');
                }
            });
        });

        // Update invoice items when form is submitted
        $('#saleForm').on('submit', function(e) {
            updateOrderItemsInput();
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>
