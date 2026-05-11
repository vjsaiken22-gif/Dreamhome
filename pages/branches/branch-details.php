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

<title>Branch Details</title>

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
Branch Details
</h1>

<div class="details-box">

<p><strong>Branch No:</strong>
<?php echo $row['branch_no']; ?></p>

<p><strong>Street:</strong>
<?php echo $row['street']; ?></p>

<p><strong>Area:</strong>
<?php echo $row['area']; ?></p>

<p><strong>City:</strong>
<?php echo $row['city']; ?></p>

<p><strong>Postcode:</strong>
<?php echo $row['postcode']; ?></p>

<p><strong>Telephone:</strong>
<?php echo $row['telephone']; ?></p>

<p><strong>Fax:</strong>
<?php echo $row['fax']; ?></p>

</div>

</div>

</body>
</html>