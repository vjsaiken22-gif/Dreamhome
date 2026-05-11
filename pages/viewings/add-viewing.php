<!DOCTYPE html>
<html>

<head>

    <title>Add Viewing</title>

    <link rel="stylesheet" href="../../assets/css/viewing.css">

</head>

<body>

<a href="viewing-list.php" class="back-btn">
    ← Viewing List
</a>

<br><br>

<div class="form-container">

    <h1 class="page-title">Add Viewing</h1>

    <form action="../../actions/viewing-actions.php"
    method="POST"
    onsubmit="return confirm('Add this viewing record?')">

        <div class="form-group">

            <label>Renter No</label>

            <input type="text"
            name="renter_no"
            required>

        </div>

        <div class="form-group">

            <label>Property No</label>

            <input type="text"
            name="property_no"
            required>

        </div>

        <div class="form-group">

            <label>View Date</label>

            <input type="date"
            name="view_date"
            required>

        </div>

        <div class="form-group">

            <label>Comments</label>

            <textarea name="comments"></textarea>

        </div>

        <button type="submit"
        name="add_viewing"
        class="submit-btn">

            Save Viewing

        </button>

    </form>

</div>

</body>
</html>