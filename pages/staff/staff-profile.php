<?php

include '../../config/database.php';
include '../../includes/auth-check.php';

$id = $_GET['id'];

$query = mysqli_query($conn,
    "SELECT * FROM staff
    WHERE staff_no='$id'"
);

$row = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Staff Profile</title>

<link rel="stylesheet"
href="../../assets/css/staff.css">

</head>

<body>

<a href="staff-list.php" class="home-button">
    ← Staff List
</a>

<div class="profile-container fade-in">

    <h1>Staff Profile</h1>

    <div class="profile-info">

        <div class="info-box">
            <span>Staff No</span>
            <strong><?php echo $row['staff_no']; ?></strong>
        </div>

        <div class="info-box">
            <span>Name</span>
            <strong>
                <?php
                echo $row['fname'] . " " . $row['lname'];
                ?>
            </strong>
        </div>

        <div class="info-box">
            <span>Telephone</span>
            <strong><?php echo $row['telephone']; ?></strong>
        </div>

        <div class="info-box">
            <span>Address</span>
            <strong><?php echo $row['address']; ?></strong>
        </div>

        <div class="info-box">
            <span>Position</span>
            <strong><?php echo $row['position']; ?></strong>
        </div>

        <div class="info-box">
            <span>Salary</span>
            <strong>
                ₱<?php
                echo number_format($row['salary'],2);
                ?>
            </strong>
        </div>

        <div class="info-box">
            <span>NIN</span>
            <strong><?php echo $row['nin']; ?></strong>
        </div>

        <div class="info-box">
            <span>Branch No</span>
            <strong><?php echo $row['branch_no']; ?></strong>
        </div>

        <div class="info-box">
            <span>Date Joined</span>
            <strong><?php echo $row['date_joined']; ?></strong>
        </div>

    </div>

</div>

</body>
</html>