<?php include '../../includes/auth-check.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Add Staff</title>

    <link rel="stylesheet"
    href="../../assets/css/staff.css">

</head>

<body>

<a href="staff-list.php" class="home-button">
    ← Staff List
</a>

<div class="form-container">

<h1>Add Staff</h1>

<form action="../../actions/staff-actions.php"
method="POST">

    <input type="text"
    name="staff_no"
    placeholder="Staff Number"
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

    <select name="sex" required>

        <option value="">Select Sex</option>

        <option value="Male">Male</option>

        <option value="Female">Female</option>

    </select>

    <input type="date"
    name="dob"
    required>

    <input type="text"
    name="nin"
    placeholder="NIN"
    required>

    <input type="text"
    name="position"
    placeholder="Position"
    required>

    <input type="number"
    step="0.01"
    name="salary"
    placeholder="Salary"
    required>

    <input type="text"
    name="branch_no"
    placeholder="Branch Number"
    required>

    <input type="date"
    name="date_joined"
    required>

    <input type="text"
    name="username"
    placeholder="Username"
    required>

    <input type="password"
    name="password"
    placeholder="Password"
    required>

    <button type="submit"
    name="add_staff">
        Add Staff
    </button>

</form>

</div>

</body>
</html>