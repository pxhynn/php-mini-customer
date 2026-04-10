<?php
$customers = require __DIR__ . '/../src/Data/customers.php';
require __DIR__ . '/../src/Helpers/functions.php';

$totalCustomers = count($customers);
$totalPoints = getTotalPoints($customers);
$vipCustomers = getVIPCustomers($customers);
$vipCount = count($vipCustomers);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers</title>
</head>
<body>
    <h1>Customer Directory</h1>
    
    <h2>Statistics</h2>
    <ul>
        <li>Total customers: <?php echo $totalCustomers; ?></li>
        <li>Total reward points: <?php echo $totalPoints; ?></li>
        <li>VIP customers (Gold & Diamond): <?php echo $vipCount; ?></li>
    </ul>

    <h2>Customer List</h2>
    <?php foreach ($customers as $customer): ?>
        <div style="margin-bottom: 16px; padding: 8px; border: 1px solid #ccc;">
            <p><strong>Name:</strong> <?php echo formatCustomerName($customer['name']); ?></p>
            <p><strong>Phone:</strong> <?php echo $customer['phone']; ?></p>
            <p><strong>Group:</strong> <?php echo $customer['group']; ?></p>
            <p><strong>Points:</strong> <?php echo $customer['points']; ?></p>
            <p><strong>Tier:</strong> <?php echo getCustomerTier($customer['points']); ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>