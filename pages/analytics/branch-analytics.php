<?php

include '../../config/database.php';

$branch = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM branch"));

?>

<!DOCTYPE html>
<html>

<head>

    <title>Branch Analytics</title>

    <link rel="stylesheet"
    href="../../assets/css/analytics.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<a href="analytics.php"
class="back-btn">

    ← Analytics

</a>

<div class="analytics-container">

    <h1 class="page-title">
        Branch Analytics
    </h1>

    <div class="card-grid">

        <div class="analytics-card blue">
            <h2><?php echo $branch; ?></h2>
            <p>Total Branches</p>
        </div>

        <div class="analytics-card orange">
            <h2>London</h2>
            <p>Top Performing Branch</p>
        </div>

    </div>

    <div class="chart-box">

        <h2 class="chart-title">
            Branch Performance
        </h2>

        <canvas id="branchChart"></canvas>

    </div>

</div>

<script>

const branchChart = document.getElementById('branchChart');

new Chart(branchChart, {

    type: 'pie',

    data: {

        labels: [
            'B1',
            'B2',
            'B3'
        ],

        datasets: [{

            data: [
                45,
                25,
                30
            ],

            backgroundColor: [
                '#3b82f6',
                '#10b981',
                '#f59e0b'
            ]

        }]

    },

    options: {

        responsive: true

    }

});

</script>

<script src="../../js/analytics.js"></script>

</body>
</html>