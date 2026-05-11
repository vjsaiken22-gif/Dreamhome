<?php

include '../config/database.php';


if(isset($_POST['add_lease'])){

    $lease_no = $_POST['lease_no'];
    $property_no = $_POST['property_no'];
    $renter_no = $_POST['renter_no'];
    $staff_no = $_POST['staff_no'];
    $rent = $_POST['rent'];
    $deposit = $_POST['deposit'];
    $payment_method = $_POST['payment_method'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    mysqli_query($conn,

    "INSERT INTO lease
    VALUES(
    '$lease_no',
    '$property_no',
    '$renter_no',
    '$staff_no',
    '$rent',
    '$deposit',
    '$payment_method',
    '$start_date',
    '$end_date'
    )");

    header("Location: ../pages/leases/lease-list.php");

}



if(isset($_POST['update_lease'])){

    $lease_no = $_POST['lease_no'];

    mysqli_query($conn,

    "UPDATE lease SET

    property_no='$_POST[property_no]',
    renter_no='$_POST[renter_no]',
    staff_no='$_POST[staff_no]',
    rent='$_POST[rent]',
    deposit='$_POST[deposit]',
    payment_method='$_POST[payment_method]',
    start_date='$_POST[start_date]',
    end_date='$_POST[end_date]'

    WHERE lease_no='$lease_no'");

    header("Location: ../pages/leases/lease-list.php");

}



if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,
    "DELETE FROM lease WHERE lease_no='$id'");

    header("Location: ../pages/leases/lease-list.php");

}

?>