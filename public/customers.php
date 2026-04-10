<?php
$customers = require __DIR__ . '/../src/Data/customers.php';
require __DIR__ . '/../src/Helpers/functions.php';

$totalCustomers = count($customers);
$totalPoints = getTotalPoints($customers);
$vipCustomers = getVIPCustomers($customers);
$vipCount = count($vipCustomers);

// Gọi hàm sắp xếp mảng vừa tạo
$sortedCustomers = sortCustomersByPoints($customers);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers List</title>
    <style>
        /* [TÍNH NĂNG LÀM THÊM]: Trang trí bảng và màu sắc */
        table { border-collapse: collapse; width: 100%; max-width: 700px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .Diamond { color: blue; font-weight: bold; }
        .Gold { color: orange; font-weight: bold; }
        .Standard { color: gray; }
    </style>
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
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Group</th>
                <th>Points</th>
                <th>Tier</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sortedCustomers as $customer): ?>
                <?php $tier = getCustomerTier($customer['points']); ?>
                <tr>
                    <td><?php echo formatCustomerName($customer['name']); ?></td>
                    <td><?php echo $customer['phone']; ?></td>
                    <td><?php echo $customer['group']; ?></td>
                    <td><?php echo $customer['points']; ?></td>
                    <td class="<?php echo $tier; ?>"><?php echo $tier; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>