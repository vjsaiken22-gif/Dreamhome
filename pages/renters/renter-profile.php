<?php

include "../../config/database.php";

if (!isset($_GET['id'])) {
    header("Location: renter-list.php");
    exit();
}

$id = $_GET['id'];

$query = "SELECT * FROM renter WHERE renter_no = '$id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "Renter not found.";
    exit();
}

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Renter Profile</title>

    <link rel="stylesheet" href="../../assets/css/renter.css">

</head>

<body>

    <a href="renter-list.php" class="home-button">
        ← Renter List
    </a>

    <div class="profile-card">

        <div class="profile-header">

            <div class="profile-avatar">
                <?php echo strtoupper(substr($row['fname'], 0, 1)); ?>
            </div>

            <div>
                <h1>
                    <?php echo $row['fname'] . " " . $row['lname']; ?>
                </h1>

                <p>
                    Renter ID:
                    <?php echo $row['renter_no']; ?>
                </p>
            </div>

        </div>

        <div class="profile-info">

            <div class="info-box">
                <span>Address</span>

                <strong>
                    <?php echo $row['address']; ?>
                </strong>
            </div>

            <div class="info-box">
                <span>Telephone</span>

                <strong>
                    <?php echo $row['telephone']; ?>
                </strong>
            </div>

            <div class="info-box">
                <span>Preferred Type</span>

                <strong>
                    <?php echo $row['preferred_type']; ?>
                </strong>
            </div>

            <div class="info-box">
                <span>Maximum Rent</span>

                <strong>
                    ₱<?php echo number_format($row['max_rent'], 2); ?>
                </strong>
            </div>

        </div>

    </div>

</body>

</html>