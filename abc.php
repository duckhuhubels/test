<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'] ?? '';
    $address = $_POST['address'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $or = $_POST['or'] ?? '';
    $merch = $_POST['merch'] ?? '';
    $units = (int)($_POST['units'] ?? 0);
    $mode = $_POST['mode'] ?? '';
    $services = $_POST['services'] ?? '';
    $cash = (float)($_POST['cash'] ?? 0);
    $cashier = $_POST['cashier'] ?? '';
    $cash_rendered = (float)($_POST['cash_rendered'] ?? 0);

    $price = 0;
    if ($merch == "W") {
        if ($units <= 25) {
            $price = 25500.70;
        } elseif ($units <= 50) {
            $price = 20000.40;
        } elseif ($units <= 100) {
            $price = 18000.30;
        } else {
            $price = 15300.25;
        }
    }

    $subtotal1 = $units * $price;
    $subtotal2 = 3000; 
    $total = $subtotal1 + $subtotal2;
    $vat = $total * 0.05;
    $vatSales = $total - $vat;
    
    $change = 0;
    $balance = 0;
    if ($mode == 'Cash') {
        $change = max($cash_rendered - $total, 0);
        $balance = max($total - $cash_rendered, 0);
    }

    echo "<h2>ABC COMPANY OFFICIAL RECEIPT</h2>";
    echo "<p><strong>Receipt #:</strong> $or</p>";
    echo "<p><strong>Date:</strong> " . date('m/d/Y') . "</p>";
    
    echo "<h3>CUSTOMER INFORMATION</h3>";
    echo "<p><strong>Name:</strong> $name</p>";
    echo "<p><strong>Address:</strong> $address</p>";
    echo "<p><strong>Contact:</strong> $contact</p>";
    
    echo "<h3>TRANSACTION DETAILS</h3>";
    echo "<p><strong>Payment Method:</strong> $mode</p>";
    echo "<p><strong>Service Type:</strong> $services</p>";
    echo "<p><strong>Units Ordered:</strong> $units</p>";
    
    echo "<h3>PAYMENT SUMMARY</h3>";
    echo "<p>Product Subtotal: PHP " . number_format($subtotal1, 2) . "</p>";
    echo "<p>Service Charge: PHP " . number_format($subtotal2, 2) . "</p>";
    echo "<p>Total Amount: PHP " . number_format($total, 2) . "</p>";
    echo "<p>VAT (5%): PHP " . number_format($vat, 2) . "</p>";
    
    if ($mode == 'Cash') {
        echo "<p>Cash Rendered: PHP " . number_format($cash_rendered, 2) . "</p>";
        echo "<p>Change: PHP " . number_format($change, 2) . "</p>";
    } elseif ($mode == 'Check') {
        echo "<p>Paid by Check: PHP " . number_format($cash, 2) . "</p>";
    } elseif ($mode == 'Credit Card') {
        echo "<p>Paid by Credit Card: PHP " . number_format($cash, 2) . "</p>";
    }
    
    echo "<p>Balance Due: PHP " . number_format($balance, 2) . "</p>";
    echo "<p><strong>Processed by:</strong> $cashier</p>";
    echo "<p>Thank you for your business!</p>";
    exit;
}
?>

<h2>ABC COMPANY</h2>
<h4>Bacoor, Cavite</h4>
<form method="POST">
    <h3>Customer Information</h3>
    <p>Name: <input type="text" name="name" required></p>
    <p>Address: <input type="text" name="address" required></p>
    <p>Contact #: <input type="text" name="contact" required></p>
    
    <h3>Order Details</h3>
    <p>Receipt #: <input type="text" name="or" required></p>
    <p>Merchandising (W/R): <input type="text" name="merch" required></p>
    <p>Units: <input type="number" name="units" min="1" required></p>
    
    <p>Payment Mode:
        <select name="mode" required>
            <option value="Cash">Cash</option>
            <option value="Check">Check</option>
            <option value="Credit Card">Credit Card</option>
        </select>
    </p>
    
    <p>Service Type:
        <select name="services" required>
            <option value="Air Flight">Air Flight</option>
            <option value="Land Travel">Land Travel</option>
            <option value="Sea Travel">Sea Travel</option>
        </select>
    </p>
     
    <p>Cash Rendered: <input type="number" name="cash_rendered" min="0" step="0.01"></p>
    <p>Cashier: <input type="text" name="cashier" required></p>
    
    <p><input type="submit" name="submit" value="Submit"></p>
</form>