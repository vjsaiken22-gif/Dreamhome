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

    <title>Edit Owner</title>

    <link rel="stylesheet"
    href="../../assets/css/owner.css">

</head>

<body>

<a href="owner-list.php" class="back-btn">
    ← Owner List
</a>

<div class="container">

<h1 class="page-title">
    Edit Owner
</h1>

<form action="../../actions/owner-actions.php"
method="POST"
class="update-form">

    <input type="hidden"
    name="owner_no"
    value="<?php echo $row['owner_no']; ?>">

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

    <button type="submit"
    name="update_owner"
    class="submit-btn">

        Update Owner

    </button>

</form>

</div>
<script src="../../js/owner.js"></script>
</body>
</html>