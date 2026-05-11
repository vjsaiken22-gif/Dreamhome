<?php
include '../../config/database.php';

$query = "SELECT * FROM advertisement";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Advertisement List</title>
    <link rel="stylesheet" href="../../assets/css/ads.css">
</head>

<body>

<a href="../../dashboard.php" class="back-btn">
    ← Dashboard
</a>

<div class="list-container">

    <div class="list-header">

        <h1 class="page-title">
            Advertisement List
        </h1>

        <a href="add-ad.php" class="add-button">
            + Add Advertisement
        </a>

    </div>

    <table>

        <tr>
            <th>ID</th>
            <th>Property No</th>
            <th>Platform</th>
            <th>Ad Date</th>
            <th>Actions</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>

        <tr>

            <td><?= $row['ad_id']; ?></td>
            <td><?= $row['property_no']; ?></td>
            <td><?= $row['platform']; ?></td>
            <td><?= $row['ad_date']; ?></td>

            <td class="actions">

                <a href="ad-detail.php?id=<?= $row['ad_id']; ?>"
                   class="view-btn">
                    View
                </a>

                <a href="edit-ad.php?id=<?= $row['ad_id']; ?>"
                   class="edit-btn">
                    Edit
                </a>

                <a href="../../actions/advertisement-actions.php?delete=<?= $row['ad_id']; ?>"
                   class="delete-btn"
                   onclick="return confirm('Delete this advertisement permanently?')">
                    Delete
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

<script src="../../assets/js/ads.js"></script>

</body>
</html>