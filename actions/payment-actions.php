<?php

include '../config/database.php';

if(isset($_POST['add_payment'])) {

    $lease_no = $_POST['lease_no'];
    $payment_date = $_POST['payment_date'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $payment_status = $_POST['payment_status'];

    $query = "INSERT INTO payment
    (lease_no, payment_date, amount, payment_method, payment_status)

    VALUES

    ('$lease_no', '$payment_date', '$amount', '$payment_method', '$payment_status')";

    mysqli_query($conn, $query);

    header("Location: ../pages/payments/payment-list.php");
}

if(isset($_POST['update_payment'])) {

    $payment_id = $_POST['payment_id'];
    $lease_no = $_POST['lease_no'];
    $payment_date = $_POST['payment_date'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $payment_status = $_POST['payment_status'];

    $query = "UPDATE payment SET

    lease_no='$lease_no',
    payment_date='$payment_date',
    amount='$amount',
    payment_method='$payment_method',
    payment_status='$payment_status'

    WHERE payment_id='$payment_id'";

    mysqli_query($conn, $query);

    header("Location: ../pages/payments/payment-list.php");
}

if(isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $query = "DELETE FROM payment
    WHERE payment_id='$id'";

    mysqli_query($conn, $query);

    header("Location: ../pages/payments/payment-list.php");
}
?>