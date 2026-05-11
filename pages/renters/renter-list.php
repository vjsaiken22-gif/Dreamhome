<?php
include '../../config/database.php';

$query = "SELECT * FROM renter";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Renter List</title>
    <link rel="stylesheet" href="../../assets/css/renter.css">
</head>

<body>

<a href="../../dashboard.php" class="home-button">
    ← Dashboard
</a>

<div class="page-container">

    <div class="page-header">
        <h1 class="page-title">Renter List</h1>

        <a href="add-renter.php" class="add-btn">
            + Add Renter
        </a>
    </div>

    <div class="table-container">

        <table>

            <thead>
                <tr>
                    <th>Renter No</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Telephone</th>
                    <th>Preferred Type</th>
                    <th>Max Rent</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td><?php echo $row['renter_no']; ?></td>

                    <td>
                        <?php
                        echo $row['fname'] . ' ' . $row['lname'];
                        ?>
                    </td>

                    <td><?php echo $row['address']; ?></td>

                    <td><?php echo $row['telephone']; ?></td>

                    <td><?php echo $row['preferred_type']; ?></td>

                    <td>
                        ₱<?php echo number_format($row['max_rent'], 2); ?>
                    </td>

                    <td class="action-links">

                        <a class="view-link"
                        href="renter-profile.php?id=<?php echo $row['renter_no']; ?>">
                            View
                        </a>

                        <a class="edit-link edit-btn"
                        href="edit-renter.php?id=<?php echo $row['renter_no']; ?>">
                            Edit
                        </a>

                        <a class="delete-link delete-btn"
                        href="../../actions/renter-actions.php?delete=<?php echo $row['renter_no']; ?>">
                            Delete
                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<script src="../../assets/js/renter.js"></script>

</body>
</html>