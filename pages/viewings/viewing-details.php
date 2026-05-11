<?php

include '../../config/database.php';

$id = $_GET['id'];

$query = mysqli_query($conn,
"SELECT * FROM viewing WHERE viewing_id='$id'");

$row = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Viewing Details</title>

    <link rel="stylesheet" href="../../assets/css/viewing.css">

</head>

<body>

<a href="viewing-list.php" class="back-btn">
    ← Viewing List
</a>

<br><br>

<div class="details-container">

    <h1 class="page-title" style="color:#222;">
        Viewing Details
    </h1>

    <div class="detail-row">

        <div class="detail-label">
            Viewing ID
        </div>

        <div class="detail-value">
            <?php echo $row['viewing_id']; ?>
        </div>

    </div>

    <div class="detail-row">

        <div class="detail-label">
            Renter No
        </div>

        <div class="detail-value">
            <?php echo $row['renter_no']; ?>
        </div>

    </div>

    <div class="detail-row">

        <div class="detail-label">
            Property No
        </div>

        <div class="detail-value">
            <?php echo $row['property_no']; ?>
        </div>

    </div>

    <div class="detail-row">

        <div class="detail-label">
            View Date
        </div>

        <div class="detail-value">
            <?php echo $row['view_date']; ?>
        </div>

    </div>

    <div class="detail-row">

        <div class="detail-label">
            Comments
        </div>

        <div class="detail-value">
            <?php echo $row['comments']; ?>
        </div>

    </div>

</div>

</body>
</html>