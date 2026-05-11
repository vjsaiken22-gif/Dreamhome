<?php
include '../../config/database.php';

$query = "SELECT * FROM payment";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Payment List</title>

    <link rel="stylesheet"
    href="../../assets/css/payment.css">

</head>

<body>

<a href="../../dashboard.php" class="back-btn">
    ← Dashboard
</a>

<div class="container">

    <div class="header-section">

        <h1 class="page-title">
            Payments
        </h1>

        <a href="add-payment.php"
        class="add-btn">
            + Add Payment
        </a>

    </div>

    <table>

        <thead>

            <tr>

                <th>Payment ID</th>
                <th>Lease No</th>
                <th>Payment Date</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
                <th>Actions</th>

            </tr>

        </thead>

        <tbody>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td><?php echo $row['payment_id']; ?></td>
                <td><?php echo $row['lease_no']; ?></td>
                <td><?php echo $row['payment_date']; ?></td>
                <td><?php echo $row['amount']; ?></td>
                <td><?php echo $row['payment_method']; ?></td>
                <td><?php echo $row['payment_status']; ?></td>

                <td class="action-buttons">

                    <a href="payment-details.php?id=<?php echo $row['payment_id']; ?>"
                    class="view-btn">
                        View
                    </a>

                    <a href="edit-payment.php?id=<?php echo $row['payment_id']; ?>"
                    class="edit-btn">
                        Edit
                    </a>

                    <a href="../../actions/payment-actions.php?delete=<?php echo $row['payment_id']; ?>"
                    class="delete-btn"
                    onclick="return confirm('Delete this payment?')">
                        Delete
                    </a>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>