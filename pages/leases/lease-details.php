<?php

include '../../config/database.php';

$id = $_GET['id'];

$query = mysqli_query($conn,
"SELECT * FROM lease WHERE lease_no='$id'");

$row = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Lease Details</title>

    <link rel="stylesheet" href="../../assets/css/leases.css">

</head>

<body>

<div class="fade-in">

    <a href="lease-list.php" class="home-button">
        ← Lease List
    </a>

    <div class="profile-container">

        <h1>Lease Details</h1>

        <div class="profile-info">

            <div class="info-box">
                <span>Lease No</span>
                <strong><?php echo $row['lease_no']; ?></strong>
            </div>

            <div class="info-box">
                <span>Property</span>
                <strong><?php echo $row['property_no']; ?></strong>
            </div>

            <div class="info-box">
                <span>Renter</span>
                <strong><?php echo $row['renter_no']; ?></strong>
            </div>

            <div class="info-box">
                <span>Staff</span>
                <strong><?php echo $row['staff_no']; ?></strong>
            </div>

            <div class="info-box">
                <span>Rent</span>
                <strong>
                    ₱<?php echo number_format($row['rent'],2); ?>
                </strong>
            </div>

            <div class="info-box">
                <span>Deposit</span>
                <strong>
                    ₱<?php echo number_format($row['deposit'],2); ?>
                </strong>
            </div>

            <div class="info-box">
                <span>Payment Method</span>
                <strong><?php echo $row['payment_method']; ?></strong>
            </div>

            <div class="info-box">
                <span>Start Date</span>
                <strong><?php echo $row['start_date']; ?></strong>
            </div>

            <div class="info-box">
                <span>End Date</span>
                <strong><?php echo $row['end_date']; ?></strong>
            </div>

        </div>

    </div>

</div>

</body>

<script src="../../assets/js/lease.js"></script>

</html>