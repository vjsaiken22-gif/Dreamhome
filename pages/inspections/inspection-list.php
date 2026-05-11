<?php

include '../../config/database.php';
include '../../includes/auth-check.php';

$query = mysqli_query($conn, "SELECT * FROM inspection ORDER BY inspection_id ASC");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inspection List</title>

    <link rel="stylesheet" href="../../assets/css/inspection.css">

</head>

<body>

<a href="../../dashboard.php" class="back-btn">
    ← Dashboard
</a>

<div class="list-container fade-in">

    <div class="list-header">

        <h1 class="page-title">Inspection List</h1>

        <a href="add-inspection.php" class="add-button">
            + Add Inspection
        </a>

    </div>

    <table>

        <thead>

            <tr>
                <th>ID</th>
                <th>Property No</th>
                <th>Staff No</th>
                <th>Inspection Date</th>
                <th>Comments</th>
                <th>Actions</th>
            </tr>

        </thead>

        <tbody>

        <?php while($row = mysqli_fetch_assoc($query)) { ?>

            <tr>

                <td><?php echo $row['inspection_id']; ?></td>

                <td><?php echo $row['property_no']; ?></td>

                <td><?php echo $row['staff_no']; ?></td>

                <td><?php echo $row['inspection_date']; ?></td>

                <td><?php echo $row['comments']; ?></td>

                <td class="actions">

                    <a href="inspection-details.php?id=<?php echo $row['inspection_id']; ?>" class="view-btn">
                        View
                    </a>

                    <a href="edit-inspection.php?id=<?php echo $row['inspection_id']; ?>" class="edit-btn">
                        Edit
                    </a>

                    <a href="../../actions/inspection-actions.php?delete=<?php echo $row['inspection_id']; ?>"
                       class="delete-btn delete-link">
                        Delete
                    </a>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

<script src="../../assets/js/inspection.js"></script>

</body>
</html>