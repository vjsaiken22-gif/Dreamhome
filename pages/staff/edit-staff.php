<?php

include '../../config/database.php';
include '../../includes/auth-check.php';

$id = $_GET['id'];

$query = mysqli_query($conn,
    "SELECT * FROM staff
    WHERE staff_no='$id'"
);

$row = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Edit Staff</title>

    <link rel="stylesheet"
    href="../../assets/css/staff.css">

</head>

<body>

<a href="staff-list.php" class="home-button">
    ← Staff List
</a>

<div class="form-container">

<h1>Edit Staff</h1>

<form action="../../actions/staff-actions.php"
method="POST">

<input type="hidden"
name="staff_no"
value="<?php echo $row['staff_no']; ?>">

<input type="text"
name="fname"
value="<?php echo $row['fname']; ?>"
required>

<input type="text"
name="lname"
value="<?php echo $row['lname']; ?>"
required>

<input type="text"
name="address"
value="<?php echo $row['address']; ?>"
required>

<input type="text"
name="telephone"
value="<?php echo $row['telephone']; ?>"
required>

<input type="text"
name="nin"
value="<?php echo $row['nin']; ?>"
required>

<input type="text"
name="position"
value="<?php echo $row['position']; ?>"
required>

<input type="number"
step="0.01"
name="salary"
value="<?php echo $row['salary']; ?>"
required>

<input type="text"
name="branch_no"
value="<?php echo $row['branch_no']; ?>"
required>

<input type="date"
name="date_joined"
value="<?php echo $row['date_joined']; ?>"
required>

<input type="text"
name="username"
value="<?php echo $row['username']; ?>"
required>

<input type="text"
name="password"
value="<?php echo $row['password']; ?>"
required>

<button type="submit"
name="update_staff">
    Update Staff
</button>

</form>

</div>

<script src="../../assets/js/staff.js"></script>

</body>
</html>