<?php

include '../../config/database.php';

$id = $_GET['id'];

$query = "SELECT * FROM payment
WHERE payment_id='$id'";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Payment</title>

    <link rel="stylesheet"
    href="../../assets/css/payment.css">

</head>

<body>

<a href="payment-list.php" class="back-btn">
    ← Payment List
</a>

<div class="container">

<h1 class="page-title">
    Edit Payment
</h1>

<form action="../../actions/payment-actions.php"
method="POST"
class="update-form"
onsubmit="return confirm('Update this payment?')">

    <input type="hidden"
    name="payment_id"
    value="<?php echo $row['payment_id']; ?>">

    <input type="text"
    name="lease_no"
    value="<?php echo $row['lease_no']; ?>"
    required>

    <input type="date"
    name="payment_date"
    value="<?php echo $row['payment_date']; ?>"
    required>

    <input type="number"
    step="0.01"
    name="amount"
    value="<?php echo $row['amount']; ?>"
    required>

    <input type="text"
    name="payment_method"
    value="<?php echo $row['payment_method']; ?>"
    required>

    <input type="text"
    name="payment_status"
    value="<?php echo $row['payment_status']; ?>"
    required>

    <button type="submit"
    name="update_payment"
    class="submit-btn">

        Update Payment

    </button>

</form>

</div>

</body>
</html>