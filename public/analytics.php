<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$conn->select_db('ipcr_system');
$u = $conn->prepare("SELECT full_name, position, division FROM users WHERE id=?");
$u->bind_param("i", $user_id);
$u->execute();
$user = $u->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Performance Analytics</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex h-screen overflow-hidden bg-slate-100">

<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<div class="flex-1 flex flex-col overflow-hidden">

    <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6">
        <h1 class="text-xl font-bold text-slate-800">
            Performance Analytics
        </h1>
    </header>

    <main class="flex-1 overflow-y-auto p-6 space-y-6">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white rounded-xl shadow-sm p-6">
                <p class="text-sm text-slate-500">Average Rating</p>
                <h2 class="text-3xl font-bold text-blue-600 mt-2">4.32</h2>
                <p class="text-xs text-green-500 mt-1">+0.12 from last period</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <p class="text-sm text-slate-500">Completed Tasks</p>
                <h2 class="text-3xl font-bold text-slate-800 mt-2">48</h2>
                <p class="text-xs text-slate-400 mt-1">This evaluation period</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <p class="text-sm text-slate-500">Adjectival Rating</p>
                <h2 class="text-3xl font-bold text-emerald-600 mt-2">Very Satisfactory</h2>
                <p class="text-xs text-slate-400 mt-1">Based on final average</p>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">
                    Performance Trend
                </h3>
                <canvas id="trendChart"></canvas>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">
                    Rating Distribution
                </h3>
                <canvas id="ratingChart"></canvas>
            </div>

        </div>

    </main>
</div>

<script>
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
        datasets: [{
            label: 'Average Rating',
            data: [4.0, 4.1, 4.3, 4.2, 4.32],
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37,99,235,0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                min: 1,
                max: 5
            }
        }
    }
});

new Chart(document.getElementById('ratingChart'), {
    type: 'bar',
    data: {
        labels: ['5', '4', '3', '2', '1'],
        datasets: [{
            label: 'Count',
            data: [18, 20, 7, 2, 1],
            backgroundColor: '#3b82f6'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        }
    }
});
</script>

</body>
</html>