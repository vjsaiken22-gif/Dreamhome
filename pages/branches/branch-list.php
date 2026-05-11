<?php

include '../../config/database.php';

$query = "SELECT * FROM branch";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>

<title>Branch List</title>

<link rel="stylesheet"
href="../../assets/css/branch.css">

</head>

<body>

<a href="../../dashboard.php"
class="back-btn">

← Dashboard

</a>

<div class="container">

<h1 class="page-title">
Branches
</h1>

<a href="add-branch.php"
class="add-btn">

+ Add Branch

</a>

<table>

<tr>

<th>Branch No</th>
<th>Street</th>
<th>Area</th>
<th>City</th>
<th>Postcode</th>
<th>Telephone</th>
<th>Fax</th>
<th>Actions</th>

</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['branch_no']; ?></td>
<td><?php echo $row['street']; ?></td>
<td><?php echo $row['area']; ?></td>
<td><?php echo $row['city']; ?></td>
<td><?php echo $row['postcode']; ?></td>
<td><?php echo $row['telephone']; ?></td>
<td><?php echo $row['fax']; ?></td>

<td>

<div class="action-buttons">

<a href="branch-details.php?id=<?php echo $row['branch_no']; ?>"
class="view-btn">

View

</a>

<a href="edit-branch.php?id=<?php echo $row['branch_no']; ?>"
class="edit-btn">

Edit

</a>

<a href="../../actions/branch-actions.php?delete=<?php echo $row['branch_no']; ?>"
class="delete-btn"
onclick="return confirm('Delete this branch?')">

Delete

</a>

</div>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>