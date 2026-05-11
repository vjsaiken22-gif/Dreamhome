<?php

include '../../config/database.php';

$id = $_GET['id'];

$query = "SELECT * FROM payment
WHERE payment_id='$id'";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Payment Details</title>

    <link rel="stylesheet"
    href="../../assets/css/payment.css">

</head>

<body>

<a href="payment-list.php" class="back-btn">
    ← Payment List
</a>

<div class="container">

    <h1 class="page-title">
        Payment Details
    </h1>

    <div class="details-box">

        <p><strong>Payment ID:</strong> <?php echo $row['payment_id']; ?></p>

        <p><strong>Lease No:</strong> <?php echo $row['lease_no']; ?></p>

        <p><strong>Payment Date:</strong> <?php echo $row['payment_date']; ?></p>

        <p><strong>Amount:</strong> <?php echo $row['amount']; ?></p>

        <p><strong>Payment Method:</strong> <?php echo $row['payment_method']; ?></p>

        <p><strong>Status:</strong> <?php echo $row['payment_status']; ?></p>

    </div>

</div>

</body>
</html>