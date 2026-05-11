<?php

include '../config/database.php';

if(isset($_POST['add_inspection'])){

    $property_no = $_POST['property_no'];
    $staff_no = $_POST['staff_no'];
    $inspection_date = $_POST['inspection_date'];
    $comments = $_POST['comments'];

    mysqli_query($conn,
        "INSERT INTO inspection
        (property_no, staff_no, inspection_date, comments)

        VALUES

        ('$property_no',
        '$staff_no',
        '$inspection_date',
        '$comments')"
    );

    header("Location: ../pages/inspections/inspection-list.php");
    exit();

}



if(isset($_POST['update_inspection'])){

    $inspection_id = $_POST['inspection_id'];
    $property_no = $_POST['property_no'];
    $staff_no = $_POST['staff_no'];
    $inspection_date = $_POST['inspection_date'];
    $comments = $_POST['comments'];

    mysqli_query($conn,
        "UPDATE inspection SET

        property_no='$property_no',
        staff_no='$staff_no',
        inspection_date='$inspection_date',
        comments='$comments'

        WHERE inspection_id='$inspection_id'"
    );

    header("Location: ../pages/inspections/inspection-list.php");
    exit();

}



if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,
        "DELETE FROM inspection
        WHERE inspection_id='$id'"
    );

    header("Location: ../pages/inspections/inspection-list.php");
    exit();

}

?>