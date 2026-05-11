<?php

include '../../config/database.php';

$id = $_GET['id'];

$query = "SELECT * FROM owner
WHERE owner_no='$id'";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Owner Profile</title>

    <link rel="stylesheet"
    href="../../assets/css/owner.css">

</head>

<body>

<a href="owner-list.php" class="back-btn">
    ← Owner List
</a>

<div class="container">

<h1 class="page-title">
    Owner Profile
</h1>

<div class="profile-info">

<p>
<b>Owner No:</b>
<?php echo $row['owner_no']; ?>
</p>

<p>
<b>First Name:</b>
<?php echo $row['fname']; ?>
</p>

<p>
<b>Last Name:</b>
<?php echo $row['lname']; ?>
</p>

<p>
<b>Address:</b>
<?php echo $row['address']; ?>
</p>

<p>
<b>Telephone:</b>
<?php echo $row['telephone']; ?>
</p>

</div>

</div>

</body>
</html>