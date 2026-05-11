<?php

include '../../config/database.php';
include '../../includes/auth-check.php';

$query = mysqli_query($conn,
    "SELECT * FROM property
    ORDER BY property_no DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Property List</title>

    <link rel="stylesheet" href="../../assets/css/property.css">

</head>

<body>

<div class="page-container">

    <a href="../../dashboard.php" class="home-button">
        ⬅ Dashboard
    </a>

    <div class="page-header">

        <h1>Property List</h1>

        <a href="add-property.php" class="add-button">
            + Add Property
        </a>

    </div>

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>Property No</th>
                    <th>Street</th>
                    <th>City</th>
                    <th>Type</th>
                    <th>Rooms</th>
                    <th>Rent</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

            <?php while($row = mysqli_fetch_assoc($query)){ ?>

                <tr>

                    <td>
                        <?php echo $row['property_no']; ?>
                    </td>

                    <td>
                        <?php echo $row['street']; ?>
                    </td>

                    <td>
                        <?php echo $row['city']; ?>
                    </td>

                    <td>
                        <?php echo $row['type']; ?>
                    </td>

                    <td>
                        <?php echo $row['rooms']; ?>
                    </td>

                    <td>
                        ₱<?php echo number_format($row['rent'], 2); ?>
                    </td>

                    <td class="action-links">

                        <a href="property-details.php?id=<?php echo $row['property_no']; ?>">
                            View
                        </a>

                        <a href="edit-property.php?id=<?php echo $row['property_no']; ?>"
                        class="edit-btn">
                            Edit
                        </a>

                        <a href="../../actions/property-actions.php?delete=<?php echo $row['property_no']; ?>"
                        class="delete-btn">
                            Delete
                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>

<script src="../../assets/js/property.js"></script>

</html>