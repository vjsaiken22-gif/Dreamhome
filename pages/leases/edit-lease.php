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

    <title>Edit Lease</title>

    <link rel="stylesheet" href="../../assets/css/leases.css">

</head>

<body>

<div class="fade-in">

    <a href="lease-list.php" class="home-button">
        ← Lease List
    </a>

    <div class="form-container">

        <h1>Edit Lease</h1>

        <form action="../../actions/lease-actions.php" method="POST">

            <input type="hidden"
            name="lease_no"
            value="<?php echo $row['lease_no']; ?>">

            <input type="text"
            name="property_no"
            value="<?php echo $row['property_no']; ?>"
            required>

            <input type="text"
            name="renter_no"
            value="<?php echo $row['renter_no']; ?>"
            required>

            <input type="text"
            name="staff_no"
            value="<?php echo $row['staff_no']; ?>"
            required>

            <input type="number"
            step="0.01"
            name="rent"
            value="<?php echo $row['rent']; ?>"
            required>

            <input type="number"
            step="0.01"
            name="deposit"
            value="<?php echo $row['deposit']; ?>"
            required>

            <select name="payment_method">

                <option value="Cash"
                <?php if($row['payment_method']=="Cash") echo "selected"; ?>>
                Cash
                </option>

                <option value="Card"
                <?php if($row['payment_method']=="Card") echo "selected"; ?>>
                Card
                </option>

            </select>

            <input type="date"
            name="start_date"
            value="<?php echo $row['start_date']; ?>"
            required>

            <input type="date"
            name="end_date"
            value="<?php echo $row['end_date']; ?>"
            required>

            <button type="submit" name="update_lease">
                Update Lease
            </button>

        </form>

    </div>

</div>

</body>

<script src="../../assets/js/lease.js"></script>

</html>