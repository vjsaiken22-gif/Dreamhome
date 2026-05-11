<?php

include '../config/database.php';

/* ADD OWNER */
if(isset($_POST['add_owner'])){

    $owner_no = $_POST['owner_no'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $address = $_POST['address'];
    $telephone = $_POST['telephone'];

    $query = "INSERT INTO owner(owner_no, fname, lname, address, telephone)

    VALUES('$owner_no','$fname','$lname','$address','$telephone')";

    mysqli_query($conn, $query);

    header("Location: ../pages/owners/owner-list.php");
}


/* UPDATE OWNER */
if(isset($_POST['update_owner'])){

    $owner_no = $_POST['owner_no'];

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $address = $_POST['address'];
    $telephone = $_POST['telephone'];

    $query = "UPDATE owner SET

    fname='$fname',
    lname='$lname',
    address='$address',
    telephone='$telephone'

    WHERE owner_no='$owner_no'";

    mysqli_query($conn, $query);

    header("Location: ../pages/owners/owner-list.php");
}


/* DELETE OWNER */
if(isset($_GET['delete'])){

    $owner_no = $_GET['delete'];

    $query = "DELETE FROM owner WHERE owner_no='$owner_no'";

    mysqli_query($conn, $query);

    header("Location: ../pages/owners/owner-list.php");
}

?>