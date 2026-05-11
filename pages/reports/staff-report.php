<?php
include '../../config/database.php';

$query = "SELECT * FROM staff";
$result = mysqli_query($conn, $query);

$totalStaff = mysqli_num_rows($result);

$salaryQuery = mysqli_query($conn, "SELECT AVG(salary) AS avg_salary FROM staff");
$salaryData = mysqli_fetch_assoc($salaryQuery);

$avgSalary = $salaryData['avg_salary'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Report</title>

    <link rel="stylesheet" href="../../assets/css/rp-staff.css">
</head>
<body>

<div class="report-container">

    <div class="report-card">

        <div class="top-bar">

            <a href="../../dashboard.php" class="back-btn">
                ← Dashboard
            </a>

            <button class="print-btn" onclick="window.print()">
                Print Report
            </button>

        </div>

        <div class="report-header">
            <h1>Staff Report</h1>
            <p>DreamHome Management System</p>
        </div>

        <div class="stats-box">

            <div class="stat-card blue">
                <h2><?php echo $totalStaff; ?></h2>
                <p>Total Staff</p>
            </div>

            <div class="stat-card green">
                <h2>₱<?php echo number_format($avgSalary,2); ?></h2>
                <p>Average Salary</p>
            </div>

        </div>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>Staff No</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Position</th>
                        <th>Sex</th>
                        <th>DOB</th>
                        <th>Salary</th>
                        <th>Branch No</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($result) > 0): ?>

                    <?php while($row = mysqli_fetch_assoc($result)): ?>

                        <tr>
                            <td><?php echo $row['staff_no']; ?></td>
                            <td><?php echo $row['fname']; ?></td>
                            <td><?php echo $row['lname']; ?></td>
                            <td><?php echo $row['position']; ?></td>
                            <td><?php echo $row['sex']; ?></td>
                            <td><?php echo $row['dob']; ?></td>
                            <td>₱<?php echo number_format($row['salary'],2); ?></td>
                            <td><?php echo $row['branch_no']; ?></td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="empty">
                            No staff records found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>