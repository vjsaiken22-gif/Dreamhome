<?php
include '../../config/database.php';

$query = "SELECT * FROM property";
$result = mysqli_query($conn, $query);

$totalQuery = "SELECT COUNT(*) AS total_properties,
AVG(rent) AS average_rent
FROM property";

$totalResult = mysqli_query($conn, $totalQuery);
$totals = mysqli_fetch_assoc($totalResult);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Report</title>

    <link rel="stylesheet" href="../../assets/css/report-property.css">
</head>

<body>

<div class="report-container">

    <a href="../../dashboard.php" class="back-btn">
        ← Dashboard
    </a>

    <div class="header">
        <h1>Property Report</h1>

        <button onclick="window.print()" class="print-btn">
            Print Report
        </button>
    </div>

    <div class="summary-cards">

        <div class="card">
            <h2><?php echo $totals['total_properties']; ?></h2>
            <p>Total Properties</p>
        </div>

        <div class="card green">
            <h2>₱<?php echo number_format($totals['average_rent'], 2); ?></h2>
            <p>Average Rent</p>
        </div>

    </div>

    <div class="table-container">

        <table>

            <thead>
                <tr>
                    <th>Property No</th>
                    <th>Street</th>
                    <th>City</th>
                    <th>Type</th>
                    <th>Rooms</th>
                    <th>Rent</th>
                </tr>
            </thead>

            <tbody>

                <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <tr>
                    <td><?php echo $row['property_no']; ?></td>
                    <td><?php echo $row['street']; ?></td>
                    <td><?php echo $row['city']; ?></td>
                    <td><?php echo $row['type']; ?></td>
                    <td><?php echo $row['rooms']; ?></td>
                    <td>₱<?php echo number_format($row['rent'], 2); ?></td>
                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>