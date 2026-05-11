<?php

include '../config/database.php';

if(isset($_POST['add_viewing'])){

    $renter_no = $_POST['renter_no'];
    $property_no = $_POST['property_no'];
    $view_date = $_POST['view_date'];
    $comments = $_POST['comments'];

    mysqli_query($conn,

    "INSERT INTO viewing

    (renter_no, property_no, view_date, comments)

    VALUES

    ('$renter_no','$property_no','$view_date','$comments')"

    );

    header("Location: ../pages/viewings/viewing-list.php");

}

if(isset($_POST['update_viewing'])){

    $id = $_POST['viewing_id'];

    $renter_no = $_POST['renter_no'];
    $property_no = $_POST['property_no'];
    $view_date = $_POST['view_date'];
    $comments = $_POST['comments'];

    mysqli_query($conn,

    "UPDATE viewing SET

    renter_no='$renter_no',
    property_no='$property_no',
    view_date='$view_date',
    comments='$comments'

    WHERE viewing_id='$id'"

    );

    header("Location: ../pages/viewings/viewing-list.php");

}

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,

    "DELETE FROM viewing
    WHERE viewing_id='$id'"

    );

    header("Location: ../pages/viewings/viewing-list.php");

}

?>