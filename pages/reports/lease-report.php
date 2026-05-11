<?php
include '../../config/database.php';

$query = "SELECT * FROM lease";
$result = mysqli_query($conn, $query);

$totalLeases = mysqli_num_rows($result);

$leaseQuery = mysqli_query($conn, "SELECT SUM(rent) AS total_rent FROM lease");
$rentData = mysqli_fetch_assoc($leaseQuery);

$totalRent = $rentData['total_rent'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lease Report</title>

    <link rel="stylesheet" href="../../assets/css/rp-lease.css">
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
            <h1>Lease Report</h1>
            <p>DreamHome Management System</p>
        </div>

        <div class="stats-box">

            <div class="stat-card blue">
                <h2><?php echo $totalLeases; ?></h2>
                <p>Total Leases</p>
            </div>

            <div class="stat-card green">
                <h2>₱<?php echo number_format($totalRent,2); ?></h2>
                <p>Total Lease Revenue</p>
            </div>

        </div>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>Lease No</th>
                        <th>Property No</th>
                        <th>Renter No</th>
                        <th>Staff No</th>
                        <th>Rent</th>
                        <th>Deposit</th>
                        <th>Payment Method</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($result) > 0): ?>

                    <?php while($row = mysqli_fetch_assoc($result)): ?>

                        <tr>
                            <td><?php echo $row['lease_no']; ?></td>
                            <td><?php echo $row['property_no']; ?></td>
                            <td><?php echo $row['renter_no']; ?></td>
                            <td><?php echo $row['staff_no']; ?></td>
                            <td>₱<?php echo number_format($row['rent'],2); ?></td>
                            <td>₱<?php echo number_format($row['deposit'],2); ?></td>
                            <td><?php echo $row['payment_method']; ?></td>
                            <td><?php echo $row['start_date']; ?></td>
                            <td><?php echo $row['end_date']; ?></td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="empty">
                            No lease records found.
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