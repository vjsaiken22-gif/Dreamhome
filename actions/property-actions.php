<?php

include '../config/database.php';

if(isset($_POST['add_property'])){

    $property_no = $_POST['property_no'];
    $street = $_POST['street'];
    $city = $_POST['city'];
    $type = $_POST['type'];
    $rooms = $_POST['rooms'];
    $rent = $_POST['rent'];

    mysqli_query($conn,

        "INSERT INTO property
        (property_no, street, city, type, rooms, rent)

        VALUES

        ('$property_no', '$street', '$city', '$type', '$rooms', '$rent')"

    );

    header("Location: ../pages/properties/property-list.php");
    exit();
}

if(isset($_POST['update_property'])){

    $property_no = $_POST['property_no'];
    $street = $_POST['street'];
    $city = $_POST['city'];
    $type = $_POST['type'];
    $rooms = $_POST['rooms'];
    $rent = $_POST['rent'];

    mysqli_query($conn,

        "UPDATE property SET
        street='$street',
        city='$city',
        type='$type',
        rooms='$rooms',
        rent='$rent'

        WHERE property_no='$property_no'"

    );

    header("Location: ../pages/properties/property-list.php");
    exit();
}

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,
        "DELETE FROM property
        WHERE property_no='$id'"
    );

    header("Location: ../pages/properties/property-list.php");
    exit();
}