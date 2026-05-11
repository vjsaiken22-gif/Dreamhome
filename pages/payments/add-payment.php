<!DOCTYPE html>
<html>

<head>

    <title>Add Payment</title>

    <link rel="stylesheet"
    href="../../assets/css/payment.css">

</head>

<body>

<a href="payment-list.php" class="back-btn">
    ← Payment List
</a>

<div class="container">

    <h1 class="page-title">
        Add Payment
    </h1>

    <form action="../../actions/payment-actions.php"
    method="POST"
    class="update-form">

        <input type="text"
        name="lease_no"
        placeholder="Lease No"
        required>

        <input type="date"
        name="payment_date"
        required>

        <input type="number"
        step="0.01"
        name="amount"
        placeholder="Amount"
        required>

        <input type="text"
        name="payment_method"
        placeholder="Payment Method"
        required>

        <input type="text"
        name="payment_status"
        placeholder="Payment Status"
        required>

        <button type="submit"
        name="add_payment"
        class="submit-btn">

            Add Payment

        </button>

    </form>

</div>

</body>
</html>