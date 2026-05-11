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

    <title>Edit Inspection</title>

    <link rel="stylesheet" href="../../assets/css/inspection.css">

</head>

<body>

<a href="inspection-list.php" class="back-button">
    ← Inspection List
</a>

<div class="form-container fade-in">

    <h1 class="page-title">Edit Inspection</h1>

    <form action="../../actions/inspection-actions.php" method="POST" id="editInspectionForm">

        <input type="hidden" name="inspection_id"
               value="<?php echo $row['inspection_id']; ?>">

        <div class="form-group">
            <label>Property No</label>
            <input type="text" name="property_no"
                   value="<?php echo $row['property_no']; ?>" required>
        </div>

        <div class="form-group">
            <label>Staff No</label>
            <input type="text" name="staff_no"
                   value="<?php echo $row['staff_no']; ?>" required>
        </div>

        <div class="form-group">
            <label>Inspection Date</label>
            <input type="date" name="inspection_date"
                   value="<?php echo $row['inspection_date']; ?>" required>
        </div>

        <div class="form-group">
            <label>Comments</label>
            <textarea name="comments" required><?php echo $row['comments']; ?></textarea>
        </div>

        <button type="submit" name="update_inspection" class="submit-btn">
            Update Inspection
        </button>

    </form>

</div>

<script src="../../assets/js/inspection.js"></script>

</body>
</html>