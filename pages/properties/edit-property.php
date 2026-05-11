<?php

include '../../config/database.php';
include '../../includes/auth-check.php';

$id = $_GET['id'];

$query = mysqli_query($conn,
    "SELECT * FROM property
    WHERE property_no='$id'"
);

$row = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Property</title>

    <link rel="stylesheet" href="../../assets/css/property.css">

</head>

<body>

<a href="property-list.php" class="home-button">
    ⬅ Property List
</a>

<div class="form-container">

    <h1>Edit Property</h1>

    <form action="../../actions/property-actions.php" method="POST">

        <input type="hidden"
               name="property_no"
               value="<?php echo $row['property_no']; ?>">

        <input type="text"
               name="street"
               value="<?php echo $row['street']; ?>"
               required>

        <input type="text"
               name="city"
               value="<?php echo $row['city']; ?>"
               required>

        <input type="text"
               name="type"
               value="<?php echo $row['type']; ?>"
               required>

        <input type="number"
               name="rooms"
               value="<?php echo $row['rooms']; ?>"
               required>

        <input type="number"
               step="0.01"
               name="rent"
               value="<?php echo $row['rent']; ?>"
               required>

        <button type="submit" name="update_property">
            Update Property
        </button>

    </form>

</div>

</body>
</html>