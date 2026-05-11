<?php

include '../../config/database.php';

?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Owner</title>

    <link rel="stylesheet"
    href="../../assets/css/owner.css">

</head>

<body>

<a href="owner-list.php" class="back-btn">
    ← Owner List
</a>

<div class="container">

<h1 class="page-title">
    Add Owner
</h1>

<form action="../../actions/owner-actions.php"
method="POST">

    <input type="text"
    name="owner_no"
    placeholder="Owner Number"
    required>

    <input type="text"
    name="fname"
    placeholder="First Name"
    required>

    <input type="text"
    name="lname"
    placeholder="Last Name"
    required>

    <input type="text"
    name="address"
    placeholder="Address"
    required>

    <input type="text"
    name="telephone"
    placeholder="Telephone"
    required>

    <button type="submit"
    name="add_owner"
    class="submit-btn">

        Add Owner

    </button>

</form>

</div>

</body>
</html>