<?php
include '../../config/database.php';

$id = $_GET['id'];

$query = "SELECT * FROM renter WHERE renter_no='$id'";
$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Renter</title>

    <link rel="stylesheet" href="../../assets/css/renter.css">

</head>

<body>

<a href="renter-list.php" class="home-button">
    ← Renter List
</a>

<div class="form-container">

    <h1>Edit Renter</h1>

    <form action="../../actions/renter-actions.php" method="POST">

        <input type="hidden"
        name="renter_no"
        value="<?php echo $row['renter_no']; ?>">

        <div class="form-group">
            <input type="text"
            name="fname"
            value="<?php echo $row['fname']; ?>"
            required>
        </div>

        <div class="form-group">
            <input type="text"
            name="lname"
            value="<?php echo $row['lname']; ?>"
            required>
        </div>

        <div class="form-group">
            <input type="text"
            name="address"
            value="<?php echo $row['address']; ?>"
            required>
        </div>

        <div class="form-group">
            <input type="text"
            name="tel_no"
            value="<?php echo $row['telephone']; ?>"
            required>
        </div>

        <div class="form-group">
            <input type="text"
            name="pref_type"
            value="<?php echo $row['preferred_type']; ?>"
            required>
        </div>

        <div class="form-group">
            <input type="number"
            name="max_rent"
            value="<?php echo $row['max_rent']; ?>"
            required>
        </div>

        <button type="submit"
        name="update_renter"
        class="submit-btn">

            Update Renter

        </button>

    </form>

</div>

</body>
</html>