<?php

include '../../config/database.php';
include '../../includes/auth-check.php';

$query = mysqli_query($conn, "SELECT * FROM lease");

?>

<!DOCTYPE html>
<html>

<head>

    <title>Lease List</title>

    <link rel="stylesheet" href="../../assets/css/leases.css">

</head>

<body>

<div class="fade-in">

    <a href="../../dashboard.php" class="home-button">
        ← Dashboard
    </a>

    <div class="page-header">

        <h1>Lease List</h1>

        <a href="add-lease.php" class="add-btn">
            + Add Lease
        </a>

    </div>

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>Lease No</th>
                    <th>Property</th>
                    <th>Renter</th>
                    <th>Staff</th>
                    <th>Rent</th>
                    <th>Deposit</th>
                    <th>Payment</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

            <?php while($row = mysqli_fetch_assoc($query)){ ?>

                <tr>

                    <td><?php echo $row['lease_no']; ?></td>
                    <td><?php echo $row['property_no']; ?></td>
                    <td><?php echo $row['renter_no']; ?></td>
                    <td><?php echo $row['staff_no']; ?></td>

                    <td>
                        ₱<?php echo number_format($row['rent'],2); ?>
                    </td>

                    <td>
                        ₱<?php echo number_format($row['deposit'],2); ?>
                    </td>

                    <td><?php echo $row['payment_method']; ?></td>

                    <td class="action-links">

                        <a href="lease-details.php?id=<?php echo $row['lease_no']; ?>">
                            View
                        </a>

                        <a href="edit-lease.php?id=<?php echo $row['lease_no']; ?>">
                            Edit
                        </a>

                        <a href="../../actions/lease-actions.php?delete=<?php echo $row['lease_no']; ?>">
                            Delete
                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>

<script src="../../assets/js/lease.js"></script>

</html>