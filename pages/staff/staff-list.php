<?php

include '../../config/database.php';
include '../../includes/auth-check.php';

$query = mysqli_query($conn,
    "SELECT * FROM staff ORDER BY staff_no ASC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Staff List</title>

    <link rel="stylesheet"
    href="../../assets/css/staff.css">

</head>

<body>

<a href="../../dashboard.php" class="home-button">
    ← Dashboard
</a>

<div class="page-header">

    <h1>Staff List</h1>

    <a href="add-staff.php" class="add-btn">
        + Add Staff
    </a>

</div>

<div class="table-container">

<table>

    <thead>

        <tr>

            <th>Staff No</th>
            <th>Name</th>
            <th>Telephone</th>
            <th>Position</th>
            <th>Branch</th>
            <th>Salary</th>
            <th>Actions</th>

        </tr>

    </thead>

    <tbody>

    <?php while($row = mysqli_fetch_assoc($query)){ ?>

        <tr>

            <td><?php echo $row['staff_no']; ?></td>

            <td>
                <?php
                echo $row['fname'] . " " . $row['lname'];
                ?>
            </td>

            <td><?php echo $row['telephone']; ?></td>

            <td><?php echo $row['position']; ?></td>

            <td><?php echo $row['branch_no']; ?></td>

            <td>
                ₱<?php
                echo number_format($row['salary'], 2);
                ?>
            </td>

            <td class="action-links">

                <a href="staff-profile.php?id=<?php echo $row['staff_no']; ?>">
                    View
                </a>

                <a href="edit-staff.php?id=<?php echo $row['staff_no']; ?>"
                class="edit-btn">
                    Edit
                </a>

                <a href="../../actions/staff-actions.php?delete=<?php echo $row['staff_no']; ?>"
                class="delete-btn">
                    Delete
                </a>

            </td>

        </tr>

    <?php } ?>

    </tbody>

</table>

</div>

<script src="../../assets/js/staff.js"></script>

</body>
</html>