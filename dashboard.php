<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/database.php';
include 'includes/auth-check.php';

/* TOTAL COUNTS */

$propertyQuery = mysqli_query($conn, "SELECT * FROM property");
$totalProperties = mysqli_num_rows($propertyQuery);

$renterQuery = mysqli_query($conn, "SELECT * FROM renter");
$totalRenters = mysqli_num_rows($renterQuery);

$staffQuery = mysqli_query($conn, "SELECT * FROM staff");
$totalStaff = mysqli_num_rows($staffQuery);

/* RECENT PROPERTIES */

$recentProperties = mysqli_query($conn, "
    SELECT * FROM property
    ORDER BY property_no DESC
    LIMIT 5
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>DreamHome Dashboard</title>

    <link rel="stylesheet"
    href="assets/css/style.css">

    <link rel="stylesheet"
    href="assets/css/dashboard.css">

</head>

<body>

<div class="container">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo">

            <img src="assets/images/logo/logo.png"
            alt="DreamHome Logo">

        </div>

        <ul>

            <li class="active">
                <a href="dashboard.php">🏠 Dashboard</a>
            </li>

            <h4>MANAGEMENT</h4>

            <li>
                <a href="pages/properties/property-list.php">
                    🏡 Property
                </a>
            </li>

            <li>
                <a href="pages/renters/renter-list.php">
                    👥 Renters
                </a>
            </li>

            <li>
                <a href="pages/leases/lease-list.php">
                    📄 Leases
                </a>
            </li>

            <li>
                <a href="pages/viewings/viewing-list.php">
                    👁️ Viewings
                </a>
            </li>

            <li>
                <a href="pages/inspections/inspection-list.php">
                    📝 Inspections
                </a>
            </li>

            <li>
                <a href="pages/advertisements/ad-list.php">
                    📢 Ads
                </a>
            </li>

            <!-- ADMIN ONLY -->

            <?php if($_SESSION['role'] == 'Admin'){ ?>

            <li>
                <a href="pages/staff/staff-list.php">
                    🧑‍💼 Staff
                </a>
            </li>

            <li>
                <a href="pages/payments/payment-list.php">
                    💳 Payments
                </a>
            </li>

            <h4>MASTERS</h4>

            <li>
                <a href="pages/owners/owner-list.php">
                    👤 Owners
                </a>
            </li>

            <li>
                <a href="pages/branches/branch-list.php">
                    🏢 Branches
                </a>
            </li>

            <h4>REPORTS</h4>

            <li>
                <a href="pages/analytics/analytics.php">
                    📈 Analytics
                </a>
            </li>

            <li>
                <a href="pages/reports/property-report.php">
                    📊 Property
                </a>
            </li>

            <li>
                <a href="pages/reports/renter-report.php">
                    📋 Renters
                </a>
            </li>

            <li>
                <a href="pages/reports/staff-report.php">
                    🧾 Staff
                </a>
            </li>

            <li>
                <a href="pages/reports/lease-report.php">
                    📑 Lease
                </a>
            </li>

            <li>
                <a href="pages/reports/payment-report.php">
                    💳 Payments
                </a>
            </li>

            <?php } ?>

        </ul>

        <div class="logout">

            <a href="logout.php">
                ↩ Logout
            </a>

        </div>

    </div>

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <!-- BANNER -->

        <div class="top-banner">

            <div class="banner-content">

                <p class="small-text">
                    DreamHome Management System 🏡
                </p>

                <h1>
                    Manage Your<br>
                    <span>Dream</span> Home
                </h1>

                <p class="description">

                    Efficiently manage properties,
                    renters, staff, leases,
                    inspections, and advertisements
                    all in one place.

                </p>

                <div class="welcome-panel">

                    <h2>
                        Welcome Back,
                        <?php echo $_SESSION['username']; ?> 👋
                    </h2>

                    <p>

                        Monitor system records,
                        manage operations, and
                        oversee daily real estate
                        activities through the
                        DreamHome dashboard.

                    </p>

                </div>

            </div>

        </div>

        <!-- STAT CARDS -->

        <div class="cards">

            <div class="card">

                <h2>
                    <?php echo $totalProperties; ?>
                </h2>

                <p>Total Properties</p>

            </div>

            <div class="card">

                <h2>
                    <?php echo $totalRenters; ?>
                </h2>

                <p>Total Renters</p>

            </div>

            <?php if($_SESSION['role'] == 'Admin'){ ?>

            <div class="card">

                <h2>
                    <?php echo $totalStaff; ?>
                </h2>

                <p>Total Staff</p>

            </div>

            <?php } ?>

        </div>

        <!-- RECENT PROPERTIES -->

        <div class="table-section">

            <div class="table-header">

                <h3>Recent Properties</h3>

                <a href="pages/properties/property-list.php"
                class="view-all-btn">

                    View All

                </a>

            </div>

            <table>

                <thead>

                    <tr>

                        <th>Property No</th>
                        <th>Street</th>
                        <th>City</th>
                        <th>Type</th>
                        <th>Rooms</th>
                        <th>Rent</th>

                    </tr>

                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($recentProperties)){ ?>

                    <tr>

                        <td><?php echo $row['property_no']; ?></td>

                        <td><?php echo $row['street']; ?></td>

                        <td><?php echo $row['city']; ?></td>

                        <td><?php echo $row['type']; ?></td>

                        <td><?php echo $row['rooms']; ?></td>

                        <td>
                            ₱<?php echo number_format($row['rent'], 2); ?>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>