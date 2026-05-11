<!DOCTYPE html>
<html>
<head>
    <title>Add Renter</title>

    <link rel="stylesheet" href="../../assets/css/renter.css">
</head>

<body>

<a href="renter-list.php" class="home-button">
    ← Renter List
</a>

<div class="form-container">

    <h1>Add Renter</h1>

    <form action="../../actions/renter-actions.php" method="POST">

        <div class="form-group">
            <input type="text" name="renter_no" placeholder="Renter Number" required>
        </div>

        <div class="form-group">
            <input type="text" name="fname" placeholder="First Name" required>
        </div>

        <div class="form-group">
            <input type="text" name="lname" placeholder="Last Name" required>
        </div>

        <div class="form-group">
            <input type="text" name="address" placeholder="Address" required>
        </div>

        <div class="form-group">
            <input type="text" name="telephone" placeholder="Telephone Number" required>
        </div>

        <div class="form-group">
            <input type="text" name="preferred_type" placeholder="Preferred Property Type" required>
        </div>

        <div class="form-group">
            <input type="number" name="max_rent" placeholder="Maximum Rent" required>
        </div>

        <button type="submit" name="add_renter" class="submit-btn">
            Add Renter
        </button>

    </form>

</div>

</body>
</html>