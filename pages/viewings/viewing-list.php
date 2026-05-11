<?php

include '../../config/database.php';

$query = mysqli_query($conn, "SELECT * FROM viewing");

?>

<!DOCTYPE html>
<html>

<head>

    <title>Viewing List</title>

    <link rel="stylesheet" href="../../assets/css/viewing.css">

</head>

<body>

<div class="top-bar">

    <h1 class="page-title">Viewing List</h1>

    <div style="display:flex; gap:15px;">

        <a href="../../dashboard.php" class="back-btn">
            ← Dashboard
        </a>

        <a href="add-viewing.php" class="add-btn">
            + Add Viewing
        </a>

    </div>

</div>

<div class="table-container">

    <table>

        <thead>

            <tr>
                <th>ID</th>
                <th>Renter No</th>
                <th>Property No</th>
                <th>View Date</th>
                <th>Actions</th>
            </tr>

        </thead>

        <tbody>

        <?php while($row = mysqli_fetch_assoc($query)) { ?>

            <tr>

                <td><?php echo $row['viewing_id']; ?></td>
                <td><?php echo $row['renter_no']; ?></td>
                <td><?php echo $row['property_no']; ?></td>
                <td><?php echo $row['view_date']; ?></td>

                <td class="action-links">

                    <a class="view-link"
                    href="viewing-details.php?id=<?php echo $row['viewing_id']; ?>">
                        View
                    </a>

                    <a class="edit-link"
                    href="edit-viewing.php?id=<?php echo $row['viewing_id']; ?>">
                        Edit
                    </a>

                    <a class="delete-link"
                    href="../../actions/viewing-actions.php?delete=<?php echo $row['viewing_id']; ?>"
                    onclick="return confirm('Delete this viewing record?')">
                        Delete
                    </a>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

<script src="../../assets/js/viewing.js"></script>

</body>
</html>