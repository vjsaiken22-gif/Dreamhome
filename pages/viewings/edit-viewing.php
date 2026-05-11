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

    <title>Edit Viewing</title>

    <link rel="stylesheet" href="../../assets/css/viewing.css">

</head>

<body>

<a href="viewing-list.php" class="back-btn">
    ← Viewing List
</a>

<br><br>

<div class="form-container">

    <h1 class="page-title">Edit Viewing</h1>

    <form action="../../actions/viewing-actions.php"
    method="POST"
    onsubmit="return confirm('Save changes to this viewing?')">

        <input type="hidden"
        name="viewing_id"
        value="<?php echo $row['viewing_id']; ?>">

        <div class="form-group">

            <label>Renter No</label>

            <input type="text"
            name="renter_no"
            value="<?php echo $row['renter_no']; ?>"
            required>

        </div>

        <div class="form-group">

            <label>Property No</label>

            <input type="text"
            name="property_no"
            value="<?php echo $row['property_no']; ?>"
            required>

        </div>

        <div class="form-group">

            <label>View Date</label>

            <input type="date"
            name="view_date"
            value="<?php echo $row['view_date']; ?>"
            required>

        </div>

        <div class="form-group">

            <label>Comments</label>

            <textarea name="comments"><?php echo $row['comments']; ?></textarea>

        </div>

        <button type="submit"
        name="update_viewing"
        class="submit-btn">

            Update Viewing

        </button>

    </form>

</div>

</body>
</html>