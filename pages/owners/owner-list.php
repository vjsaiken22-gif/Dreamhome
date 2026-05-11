<?php

include '../../config/database.php';

$query = "SELECT * FROM owner";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Owner List</title>

    <link rel="stylesheet"
    href="../../assets/css/owner.css">

</head>

<body>

<a href="../../dashboard.php" class="back-btn">
    ← Dashboard
</a>

<div class="container">

<h1 class="page-title">
    Property Owners
</h1>

<a href="add-owner.php"
class="add-btn">

    + Add Owner

</a>

<table>

<thead>

<tr>

    <th>Owner No</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Address</th>
    <th>Telephone</th>
    <th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

    <td><?php echo $row['owner_no']; ?></td>

    <td><?php echo $row['fname']; ?></td>

    <td><?php echo $row['lname']; ?></td>

    <td><?php echo $row['address']; ?></td>

    <td><?php echo $row['telephone']; ?></td>

    <td>

        <a href="owner-profile.php?id=<?php echo $row['owner_no']; ?>"
        class="action-btn view-btn">

            View

        </a>

        <a href="edit-owner.php?id=<?php echo $row['owner_no']; ?>"
        class="action-btn edit-btn">

            Edit

        </a>

        <a href="../../actions/owner-actions.php?delete=<?php echo $row['owner_no']; ?>"
        class="action-btn delete-btn">
        Delete

        </a>

    </td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<script src="../../js/owner.js"></script>

</body>
</html>