<?php
include '../../config/database.php';

$query = "SELECT * FROM renter";
$result = mysqli_query($conn, $query);

$totalRenters = mysqli_num_rows($result);

$avgRentQuery = mysqli_query($conn,
"SELECT AVG(max_rent) AS avg_rent FROM renter");

$rentData = mysqli_fetch_assoc($avgRentQuery);

$avgRent = $rentData['avg_rent'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renter Report</title>

    <link rel="stylesheet" href="../../assets/css/rp-renter.css">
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
            <h1>Renter Report</h1>
            <p>DreamHome Management System</p>
        </div>

        <div class="stats-box">

            <div class="stat-card blue">
                <h2><?php echo $totalRenters; ?></h2>
                <p>Total Renters</p>
            </div>

            <div class="stat-card green">
                <h2>₱<?php echo number_format($avgRent,2); ?></h2>
                <p>Average Max Rent</p>
            </div>

        </div>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>Renter No</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Address</th>
                        <th>Telephone</th>
                        <th>Preferred Type</th>
                        <th>Max Rent</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($result) > 0): ?>

                    <?php while($row = mysqli_fetch_assoc($result)): ?>

                        <tr>
                            <td><?php echo $row['renter_no']; ?></td>
                            <td><?php echo $row['fname']; ?></td>
                            <td><?php echo $row['lname']; ?></td>
                            <td><?php echo $row['address']; ?></td>
                            <td><?php echo $row['telephone']; ?></td>
                            <td><?php echo $row['preferred_type']; ?></td>
                            <td>₱<?php echo number_format($row['max_rent'],2); ?></td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="empty">
                            No renter records found.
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