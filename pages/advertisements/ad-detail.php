<?php

include '../../config/database.php';

$id = $_GET['id'];

$query = "SELECT * FROM advertisement WHERE ad_id='$id'";
$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Advertisement Details</title>
    <link rel="stylesheet" href="../../assets/css/ads.css">
</head>
<body>

<a href="ad-list.php" class="back-btn">
    ← Advertisement List
</a>

<div class="details-container">

    <h1 class="page-title">Advertisement Details</h1>

    <div class="detail-row">
        <span class="label">Ad ID</span>
        <?= $row['ad_id']; ?>
    </div>

    <div class="detail-row">
        <span class="label">Property No</span>
        <?= $row['property_no']; ?>
    </div>

    <div class="detail-row">
        <span class="label">Platform</span>
        <?= $row['platform']; ?>
    </div>

    <div class="detail-row">
        <span class="label">Ad Date</span>
        <?= $row['ad_date']; ?>
    </div>

</div>

</body>
</html>