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
    <title>Edit Advertisement</title>
    <link rel="stylesheet" href="../../assets/css/ads.css">
</head>
<body>

<a href="ad-list.php" class="back-btn">
    ← Advertisement List
</a>

<div class="form-container">

    <h1 class="page-title">Edit Advertisement</h1>

    <form action="../../actions/advertisement-actions.php"
    method="POST"
    onsubmit="return confirm('Update this advertisement?')">

        <input type="hidden" name="ad_id" value="<?= $row['ad_id']; ?>">

        <div class="form-group">
            <label>Property No</label>
            <input type="text"
                   name="property_no"
                   value="<?= $row['property_no']; ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Platform</label>
            <input type="text"
                   name="platform"
                   value="<?= $row['platform']; ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Ad Date</label>
            <input type="date"
                   name="ad_date"
                   value="<?= $row['ad_date']; ?>"
                   required>
        </div>

        <button type="submit"
                name="update_ad"
                class="submit-btn"
                onclick="return confirmUpdate()">

            Update Advertisement

        </button>

    </form>

</div>

<script src="ads.js"></script>

</body>
</html>