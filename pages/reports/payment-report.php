<?php
include '../../config/database.php';

$query = "SELECT * FROM payment";
$result = mysqli_query($conn, $query);

$totalPayments = mysqli_num_rows($result);

$totalRevenueQuery = mysqli_query($conn,
"SELECT SUM(amount) AS total_revenue FROM payment");

$revenueData = mysqli_fetch_assoc($totalRevenueQuery);

$totalRevenue = $revenueData['total_revenue'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Report</title>

    <link rel="stylesheet" href="../../assets/css/rp-payment.css">
</head>
<body>

<div class="report-container">

    <div class="report-card">

        <div class="top-bar">

            <a href="../../dashboard.php" class="back-btn">
                ← Dashboard
            </a>

            <button class="print-btn" onclick="window.print()">
                Print Report
            </button>

        </div>

        <div class="report-header">
            <h1>Payment Report</h1>
            <p>DreamHome Management System</p>
        </div>

        <div class="stats-box">

            <div class="stat-card blue">
                <h2><?php echo $totalPayments; ?></h2>
                <p>Total Payments</p>
            </div>

            <div class="stat-card green">
                <h2>₱<?php echo number_format($totalRevenue, 2); ?></h2>
                <p>Total Revenue</p>
            </div>

        </div>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>Payment ID</th>
                        <th>Lease No</th>
                        <th>Payment Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($result) > 0): ?>

                    <?php while($row = mysqli_fetch_assoc($result)): ?>

                        <tr>
                            <td><?php echo $row['payment_id']; ?></td>
                            <td><?php echo $row['lease_no']; ?></td>
                            <td><?php echo $row['payment_date']; ?></td>
                            <td>₱<?php echo number_format($row['amount'],2); ?></td>
                            <td><?php echo $row['payment_method']; ?></td>
                            <td><?php echo $row['payment_status']; ?></td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty">
                            No payment records found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>