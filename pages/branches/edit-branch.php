<?php

include '../../config/database.php';

$id = $_GET['id'];

$query = "SELECT * FROM branch
WHERE branch_no='$id'";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Branch</title>

<link rel="stylesheet"
href="../../assets/css/branch.css">

</head>

<body>

<a href="branch-list.php"
class="back-btn">

← Branch List

</a>

<div class="container">

<h1 class="page-title">
Edit Branch
</h1>

<form action="../../actions/branch-actions.php"
method="POST"
class="update-form"
onsubmit="return confirm('Update this branch?')">

<input type="hidden"
name="branch_no"
value="<?php echo $row['branch_no']; ?>">

<input type="text"
name="street"
value="<?php echo $row['street']; ?>"
required>

<input type="text"
name="area"
value="<?php echo $row['area']; ?>"
required>

<input type="text"
name="city"
value="<?php echo $row['city']; ?>"
required>

<input type="text"
name="postcode"
value="<?php echo $row['postcode']; ?>"
required>

<input type="text"
name="telephone"
value="<?php echo $row['telephone']; ?>"
required>

<input type="text"
name="fax"
value="<?php echo $row['fax']; ?>">

<button type="submit"
name="update_branch"
class="submit-btn">

Update Branch

</button>

</form>

</div>

</body>
</html>