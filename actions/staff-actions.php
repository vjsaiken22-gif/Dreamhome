<?php

include '../config/database.php';

if(isset($_POST['add_staff'])){

    $staff_no = $_POST['staff_no'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $address = $_POST['address'];
    $telephone = $_POST['telephone'];
    $sex = $_POST['sex'];
    $dob = $_POST['dob'];
    $nin = $_POST['nin'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];
    $branch_no = $_POST['branch_no'];
    $date_joined = $_POST['date_joined'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    mysqli_query($conn,
        "INSERT INTO staff VALUES(
        '$staff_no',
        '$fname',
        '$lname',
        '$address',
        '$telephone',
        '$sex',
        '$dob',
        '$nin',
        '$position',
        '$salary',
        '$branch_no',
        '$date_joined',
        '$username',
        '$password'
        )"
    );

    header("Location: ../pages/staff/staff-list.php");
}

if(isset($_POST['update_staff'])){

    $staff_no = $_POST['staff_no'];

    mysqli_query($conn,
        "UPDATE staff SET

        fname='$_POST[fname]',
        lname='$_POST[lname]',
        address='$_POST[address]',
        telephone='$_POST[telephone]',
        nin='$_POST[nin]',
        position='$_POST[position]',
        salary='$_POST[salary]',
        branch_no='$_POST[branch_no]',
        date_joined='$_POST[date_joined]',
        username='$_POST[username]',
        password='$_POST[password]'

        WHERE staff_no='$staff_no'"
    );

    header("Location: ../pages/staff/staff-list.php");
}

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,
        "DELETE FROM staff
        WHERE staff_no='$id'"
    );

    header("Location: ../pages/staff/staff-list.php");
}

?>