<?php
// Original database connection code remains unchanged
session_start();
require_once 'config.php';

// Add theme handling
if (!isset($_SESSION['theme'])) {
    $_SESSION['theme'] = 'light';
}

if (isset($_POST['toggle_theme'])) {
    $_SESSION['theme'] = ($_SESSION['theme'] === 'light') ? 'dark' : 'light';
    header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $_GET['id']);
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: sale.php');
    exit;
}

$invoice_id = $_GET['id'];

// Your original database queries remain unchanged
$query = "SELECT i.*, s.*, 
          e.employee_name, 
          c.key_contact_name, 
          c.address,
          c.membership_level
          FROM invoices i
          JOIN saleorders s ON i.Saleorders_sale_order_id = s.sale_order_id
          LEFT JOIN employees e ON s.Employees_employee_id = e.employee_id
          LEFT JOIN customers c ON s.Customers_customer_id = c.customer_id
          WHERE i.invoice_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $invoice_id);
$stmt->execute();
$invoice = $stmt->get_result()->fetch_assoc();

if (!$invoice) {
    header('Location: sale.php');
    exit;
}

// Original order items query remains unchanged
$items_query = "SELECT o.*, p.product_name, p.selling_price, p.cost_price
                FROM orderdetails o
                JOIN products p ON o.Products_product_id = p.product_id
                WHERE o.Saleorders_sale_order_id = ?";

$stmt = $conn->prepare($items_query);
$stmt->bind_param("i", $invoice['Saleorders_sale_order_id']);
$stmt->execute();
$items = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $invoice_id; ?> - Audible</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Theme variables */
        :root {
            --bg-color: <?php echo $_SESSION['theme'] === 'dark' ? '#1a1a1a' : '#ffffff'; ?>;
            --text-color: <?php echo $_SESSION['theme'] === 'dark' ? '#ffffff' : '#333333'; ?>;
            --border-color: <?php echo $_SESSION['theme'] === 'dark' ? '#444444' : '#dddddd'; ?>;
            --header-bg: <?php echo $_SESSION['theme'] === 'dark' ? '#2d2d2d' : '#f8f8f8'; ?>;
            --footer-color: <?php echo $_SESSION['theme'] === 'dark' ? '#999999' : '#666666'; ?>;
            --container-bg: <?php echo $_SESSION['theme'] === 'dark' ? '#2a2a2a' : '#ffffff'; ?>;
        }

        /* Update existing styles with variables */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: var(--text-color);
            background-color: var(--bg-color);
            transition: all 0.3s ease;
        }

        .control-buttons {
            position: fixed;
            top: 20px;
            left: 20px;
            display: flex;
            gap: 10px;
            z-index: 1000;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            background-color: #FFD166;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-theme {
            background-color:rgb(82, 180, 236);
        }

        .btn:hover {
            opacity: 0.9;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid var(--border-color);
            padding: 30px;
            background-color: var(--container-bg);
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .logo-space {
            width: 200px;
            height: 80px;
            border: 2px dashed var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .company-info {
            text-align: right;
            color: var(--text-color);
        }

        .invoice-details {
            margin-bottom: 30px;
            color: var(--text-color);
        }

        .customer-details {
            margin-bottom: 30px;
            color: var(--text-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            color: var(--text-color);
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            background-color: var(--header-bg);
        }

        .totals {
            text-align: right;
            margin-top: 20px;
            color: var(--text-color);
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            color: var(--footer-color);
            font-size: 0.9em;
        }

        @media print {
            .control-buttons {
                display: none;
            }
            body {
                padding: 0;
                background-color: white;
                color: black;
            }
            .invoice-container {
                border: none;
            }
        }
    </style>
</head>
<body>
    <!-- Rest of your HTML remains exactly the same -->
    <div class="control-buttons">
        <a href="total_invoice.php" class="btn">
            <i class="fas fa-arrow-left"></i> Back to Invoices
        </a>
        <form method="POST" style="display: inline;">
            <button type="submit" name="toggle_theme" class="btn btn-theme">
                <i class="fas <?php echo $_SESSION['theme'] === 'dark' ? 'fa-sun' : 'fa-moon'; ?>"></i>
                <?php echo $_SESSION['theme'] === 'dark' ? 'Light Mode' : 'Dark Mode'; ?>
            </button>
        </form>
    </div>

    <!-- Your original invoice HTML structure remains unchanged -->
    <!-- ... rest of your existing HTML code ... -->
        <!-- Your original invoice HTML structure remains completely unchanged -->
        <div class="invoice-container">
        <div class="invoice-header">
            <div class="company-info">
                <h1><i class="fas fa-guitar"></i> Audible</h1>
                <p>Your Premier Music Store</p>
            </div>
            <div class="invoice-info">
                <h2>INVOICE</h2>
                <p>Invoice #INV-<?php echo $invoice_id; ?></p>
                <p>Invoice Date: <?php echo date('d/m/Y', strtotime($invoice['invoice_date'])); ?></p>
                <p>Sale Order #SO-<?php echo $invoice['Saleorders_sale_order_id']; ?></p>
                <p>Order Date: <?php echo date('d/m/Y', strtotime($invoice['sale_order_date'])); ?></p>
                <p>PO Reference #PO-<?php echo $invoice['po_reference']; ?></p>
            </div>
        </div>

        <div class="customer-details">
            <h3>Bill To:</h3>
            <p><?php echo htmlspecialchars($invoice['key_contact_name']); ?></p>
            <p><?php echo htmlspecialchars($invoice['address']); ?></p>
            <p>Membership Level: <?php echo htmlspecialchars($invoice['membership_level']); ?></p>
        </div>

        <div class="invoice-details">
            <p>Sales Representative: <?php echo htmlspecialchars($invoice['employee_name']); ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $subtotal = 0;
                while ($item = $items->fetch_assoc()) {
                    $total = $item['quantity'] * $item['selling_price'];
                    $subtotal += $total;
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($item['product_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($item['quantity']) . "</td>";
                    echo "<td>฿" . number_format($item['selling_price'], 2) . "</td>";
                    echo "<td>฿" . number_format($total, 2) . "</td>";
                    echo "</tr>";
                }

                // Calculate discounts
                $volume_discount = 0;
                if ($subtotal >= 40000) {
                    $volume_discount = $subtotal * 0.10;
                }

                $amount_after_volume = $subtotal - $volume_discount;
                $premium_discount = 0;
                if ($invoice['membership_level'] === 'Premium') {
                    $premium_discount = $amount_after_volume * 0.05;
                }

                $total_discount = $volume_discount + $premium_discount;
                $final_total = $subtotal - $total_discount;
                ?>
            </tbody>
        </table>

        <div class="totals">
            <p>Subtotal: ฿<?php echo number_format($subtotal, 2); ?></p>
            <?php if ($volume_discount > 0): ?>
                <p>Volume Discount (10%): -฿<?php echo number_format($volume_discount, 2); ?></p>
            <?php endif; ?>
            <?php if ($premium_discount > 0): ?>
                <p>Premium Discount (5%): -฿<?php echo number_format($premium_discount, 2); ?></p>
            <?php endif; ?>
            <p>Total Discount: -฿<?php echo number_format($total_discount, 2); ?></p>
            <p><strong>Final Total: ฿<?php echo number_format($final_total, 2); ?></strong></p>
        </div>

        <div class="footer">
            <p>Thank you for your business!</p>
            <p>Payment is due within 30 days</p>
        </div>
    </div>

</body>
</html>