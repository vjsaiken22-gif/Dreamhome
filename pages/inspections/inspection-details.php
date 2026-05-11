<?php

include '../../config/database.php';

$id = $_GET['id'];

$query = mysqli_query($conn,
    "SELECT * FROM inspection WHERE inspection_id='$id'"
);

$row = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inspection Details</title>

    <link rel="stylesheet" href="../../assets/css/inspection.css">

</head>

<body>

<a href="inspection-list.php" class="back-button">
    ← Inspection List
</a>

<div class="details-container fade-in">

    <h1 class="page-title">Inspection Details</h1>

    <div class="details-card">

        <div class="detail-row">
            <span class="label">Inspection ID</span>
            <span><?php echo $row['inspection_id']; ?></span>
        </div>

        <div class="detail-row">
            <span class="label">Property No</span>
            <span><?php echo $row['property_no']; ?></span>
        </div>

        <div class="detail-row">
            <span class="label">Staff No</span>
            <span><?php echo $row['staff_no']; ?></span>
        </div>

        <div class="detail-row">
            <span class="label">Inspection Date</span>
            <span><?php echo $row['inspection_date']; ?></span>
        </div>

        <div class="detail-row">
            <span class="label">Comments</span>
            <span><?php echo $row['comments']; ?></span>
        </div>

    </div>

</div>

<script src="../../assets/js/inspection.js"></script>

</body>
</html>