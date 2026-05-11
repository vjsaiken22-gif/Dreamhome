<?php

include '../config/database.php';

if(isset($_POST['add_renter'])){

    $renter_no = $_POST['renter_no'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $address = $_POST['address'];
    $telephone = $_POST['telephone'];
    $preferred_type = $_POST['preferred_type'];
    $max_rent = $_POST['max_rent'];

    $query = "INSERT INTO renter(

        renter_no,
        fname,
        lname,
        address,
        tel_no,
        pref_type,
        max_rent

    )

    VALUES(

        '$renter_no',
        '$fname',
        '$lname',
        '$address',
        '$telephone',
        '$preferred_type',
        '$max_rent'

    )";

    mysqli_query($conn, $query);

    header("Location: ../pages/renters/renter-list.php");

}

if(isset($_POST['update_renter'])){

    $renter_no = $_POST['renter_no'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $address = $_POST['address'];
    $tel_no = $_POST['tel_no'];
    $pref_type = $_POST['pref_type'];
    $max_rent = $_POST['max_rent'];

    $query = "UPDATE renter SET

    fname='$fname',
    lname='$lname',
    address='$address',
    tel_no='$tel_no',
    pref_type='$pref_type',
    max_rent='$max_rent'

    WHERE renter_no='$renter_no'
    ";

    mysqli_query($conn, $query);

    header("Location: ../pages/renters/renter-list.php");

}


if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    $query = "DELETE FROM renter
    WHERE renter_no='$id'";

    mysqli_query($conn, $query);

    header("Location: ../pages/renters/renter-list.php");

}

?>