<?php

function calculateSubtotal($price, $quantity) {
    return $price * $quantity;
}

function calculateDiscount($subtotal) {
    if ($subtotal > 1000) {
        return $subtotal * 0.10;
    } else {
        return $subtotal * 0.05;
    }
}

function calculateTax($subtotal, $discount) {
    $taxableAmount = $subtotal - $discount;
    return $taxableAmount * 0.12;
}

function calculateFinalAmount($subtotal, $discount, $tax) {
    return $subtotal - $discount + $tax;
}

function formatCurrency($amount) {
    return '₱' . number_format($amount, 2);
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input));
}

function isValidQuantity($quantity) {
    return is_numeric($quantity) && $quantity > 0 && $quantity <= 100;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $itemName = sanitizeInput($_POST['itemName']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    
    $errors = [];
    
    if (empty($itemName)) {
        $errors[] = "Item name is required";
    }
    
    if ($price <= 0) {
        $errors[] = "Price must be greater than 0";
    }
    
    if (!isValidQuantity($quantity)) {
        $errors[] = "Quantity must be between 1 and 100";
    }
    
    if (empty($errors)) {
        $itemNameUpper = strtoupper($itemName);
        $nameLength = strlen($itemName);
        
        $subtotal = calculateSubtotal($price, $quantity);
        $discount = calculateDiscount($subtotal);
        $tax = calculateTax($subtotal, $discount);
        $finalAmount = calculateFinalAmount($subtotal, $discount, $tax);
        
        $subtotalRounded = round($subtotal, 2);
        $discountRounded = round($discount, 2);
        $taxRounded = round($tax, 2);
        $finalAmountRounded = round($finalAmount, 2);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Processing Result</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .transaction-details {
            margin-bottom: 30px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: bold;
            color: #555;
        }
        .detail-value {
            color: #333;
        }
        .total-row {
            font-weight: bold;
            font-size: 18px;
            color: #007bff;
            border-top: 2px solid #007bff;
            padding-top: 10px;
            margin-top: 10px;
        }
        .error {
            color: red;
            background-color: #ffe6e6;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .back-btn {
            background-color: #6c757d;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 20px;
        }
        .back-btn:hover {
            background-color: #545b62;
        }
        .success {
            color: green;
            background-color: #e6ffe6;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Transaction Processing Result</h1>
        
        <?php if ($_SERVER["REQUEST_METHOD"] != "POST"): ?>
            <div class="error">
                No transaction data received. Please <a href="index.php">go back</a> and submit the form.
            </div>
        <?php elseif (!empty($errors)): ?>
            <div class="error">
                <h3>Validation Errors:</h3>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
                <p>Please <a href="index.php">go back</a> and correct the errors.</p>
            </div>
        <?php else: ?>
            <div class="success">
                Transaction processed successfully!
            </div>
            
            <div class="transaction-details">
                <h3>Transaction Summary</h3>
                
                <div class="detail-row">
                    <span class="detail-label">Item Name:</span>
                    <span class="detail-value"><?php echo $itemNameUpper; ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Name Length:</span>
                    <span class="detail-value"><?php echo $nameLength; ?> characters</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Price:</span>
                    <span class="detail-value"><?php echo formatCurrency($price); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Quantity:</span>
                    <span class="detail-value"><?php echo $quantity; ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Subtotal:</span>
                    <span class="detail-value"><?php echo formatCurrency($subtotalRounded); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Discount (<?php echo ($subtotal > 1000) ? '10%' : '5%'; ?>):</span>
                    <span class="detail-value" style="color: green;">-<?php echo formatCurrency($discountRounded); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Tax (12%):</span>
                    <span class="detail-value"><?php echo formatCurrency($taxRounded); ?></span>
                </div>
                
                <div class="detail-row total-row">
                    <span class="detail-label">Final Amount to Pay:</span>
                    <span class="detail-value"><?php echo formatCurrency($finalAmountRounded); ?></span>
                </div>
            </div>
            
            <a href="index.php" class="back-btn">Process Another Transaction</a>
        <?php endif; ?>
    </div>
</body>
</html>
