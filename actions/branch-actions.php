<?php

include '../config/database.php';

if (isset($_POST['add_branch'])) {

    $branch_no = $_POST['branch_no'];
    $street = $_POST['street'];
    $area = $_POST['area'];
    $city = $_POST['city'];
    $postcode = $_POST['postcode'];
    $telephone = $_POST['telephone'];
    $fax = $_POST['fax'];

    $query = "INSERT INTO branch
    VALUES (
        '$branch_no',
        '$street',
        '$area',
        '$city',
        '$postcode',
        '$telephone',
        '$fax'
    )";

    mysqli_query($conn, $query);

    header("Location: ../pages/branches/branch-list.php");
}

if (isset($_POST['update_branch'])) {

    $branch_no = $_POST['branch_no'];
    $street = $_POST['street'];
    $area = $_POST['area'];
    $city = $_POST['city'];
    $postcode = $_POST['postcode'];
    $telephone = $_POST['telephone'];
    $fax = $_POST['fax'];

    $query = "UPDATE branch SET
    street='$street',
    area='$area',
    city='$city',
    postcode='$postcode',
    telephone='$telephone',
    fax='$fax'
    WHERE branch_no='$branch_no'";

    mysqli_query($conn, $query);

    header("Location: ../pages/branches/branch-list.php");
}

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $query = "DELETE FROM branch
    WHERE branch_no='$id'";

    mysqli_query($conn, $query);

    header("Location: ../pages/branches/branch-list.php");
}
?>