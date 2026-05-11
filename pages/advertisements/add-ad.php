<!DOCTYPE html>
<html>
<head>
    <title>Add Advertisement</title>
    <link rel="stylesheet" href="../../assets/css/ads.css">
</head>
<body>

<a href="ad-list.php" class="back-btn">
    ← Advertisement List
</a>

<div class="form-container">

    <h1 class="page-title">Add Advertisement</h1>

    <form action="../../actions/advertisement-actions.php"
    method="POST"
    onsubmit="return confirm('Add this advertisement?')">

        <div class="form-group">
            <label>Property No</label>
            <input type="text" name="property_no" required>
        </div>

        <div class="form-group">
            <label>Platform</label>
            <input type="text" name="platform" required>
        </div>

        <div class="form-group">
            <label>Ad Date</label>
            <input type="date" name="ad_date" required>
        </div>

        <button type="submit"
                name="add_ad"
                class="submit-btn"
                onclick="return confirmAdd()">

            Add Advertisement

        </button>

    </form>

</div>

<script src="ads.js"></script>

</body>
</html>