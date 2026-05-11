<?php

include '../../config/database.php';

$query = "SELECT SUM(amount) AS total_revenue FROM payment";

$result = mysqli_query($conn,$query);

$row = mysqli_fetch_assoc($result);

$total = $row['total_revenue'];

?>

<!DOCTYPE html>
<html>

<head>

    <title>Revenue Analytics</title>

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
        Revenue Analytics
    </h1>

    <div class="card-grid">

        <div class="analytics-card green">
            <h2>₱<?php echo $total ? $total : 0; ?></h2>
            <p>Total Revenue</p>
        </div>

        <div class="analytics-card purple">
            <h2>92%</h2>
            <p>Successful Payments</p>
        </div>

    </div>

    <div class="chart-box">

        <h2 class="chart-title">
            Monthly Revenue
        </h2>

        <canvas id="revenueChart"></canvas>

    </div>

</div>

<script>

const revenueChart = document.getElementById('revenueChart');

new Chart(revenueChart, {

    type: 'line',

    data: {

        labels: [
            'January',
            'February',
            'March',
            'April',
            'May'
        ],

        datasets: [{

            label: 'Revenue',

            data: [
                1200,
                1900,
                3000,
                2400,
                4200
            ],

            borderColor: '#7c3aed',

            backgroundColor: 'rgba(124,58,237,0.2)',

            tension: 0.4,

            fill: true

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