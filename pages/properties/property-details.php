<?php

include '../../config/database.php';
include '../../includes/auth-check.php';

if(!isset($_GET['id'])){
    header("Location: property-list.php");
    exit();
}

$id = $_GET['id'];

$query = mysqli_query($conn,
    "SELECT * FROM property
    WHERE property_no='$id'"
);

if(mysqli_num_rows($query) == 0){
    header("Location: property-list.php");
    exit();
}

$row = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Property Details</title>

    <link rel="stylesheet" href="../../assets/css/property.css">

</head>

<body>

<a href="property-list.php" class="home-button">
    ← Property List
</a>

<div class="property-profile-card">

    <div class="property-header">

        <div class="property-avatar">
            🏠
        </div>

        <div>

            <h1>
                <?php echo $row['property_no']; ?>
            </h1>

            <p>
                Property Details
            </p>

        </div>

    </div>

    <div class="property-info">

        <div class="property-box">

            <span>Street</span>

            <strong>
                <?php echo $row['street']; ?>
            </strong>

        </div>

        <div class="property-box">

            <span>City</span>

            <strong>
                <?php echo $row['city']; ?>
            </strong>

        </div>

        <div class="property-box">

            <span>Property Type</span>

            <strong>
                <?php echo $row['type']; ?>
            </strong>

        </div>

        <div class="property-box">

            <span>Rooms</span>

            <strong>
                <?php echo $row['rooms']; ?>
            </strong>

        </div>

        <div class="property-box">

            <span>Monthly Rent</span>

            <strong>
                ₱<?php echo number_format($row['rent'], 2); ?>
            </strong>

        </div>

    </div>

</div>

</body>
</html>