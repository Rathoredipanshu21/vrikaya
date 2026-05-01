<?php
session_start();
// Redirect if not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}

/** * DATABASE CONNECTION FIX 
 * We use dirname(__FILE__) to ensure the path is always correct regardless of 
 * how the file is accessed (via iframe or direct link).
 */
$config_file = dirname(__FILE__) . '/../config/db.php';

if (file_exists($config_file)) {
    include_once($config_file);
} else {
    // Fallback path if dirname fails in certain environments
    include_once('../config/db.php');
}

// Check if $conn exists and is a valid MySQLi object
if (!isset($conn) || $conn->connect_error) {
    die("<div style='padding:20px; color:red; font-family:sans-serif;'>
            <b>Connection Error:</b> Database connection variable not found. 
            Please ensure ../config/db.php contains a valid \$conn variable.
         </div>");
}

/** FETCH DYNAMIC DATA **/
// Total Services
$serv_res = $conn->query("SELECT COUNT(*) as total FROM services");
$serv_count = ($serv_res) ? $serv_res->fetch_assoc()['total'] : 0;

// Total Gallery Assets
$gall_res = $conn->query("SELECT COUNT(*) as total FROM gallery");
$gall_count = ($gall_res) ? $gall_res->fetch_assoc()['total'] : 0;

// Total Inquiries
$inq_res = $conn->query("SELECT COUNT(*) as total FROM contact_inquiries");
$inq_count = ($inq_res) ? $inq_res->fetch_assoc()['total'] : 0;

/** CHART DATA: Monthly Inquiry Trends **/
$months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun"];
$monthly_data = [0, 0, 0, 0, 0, 0]; // Default placeholders

$chart_query = "SELECT MONTH(created_at) as month_num, COUNT(*) as total 
                FROM contact_inquiries 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                GROUP BY MONTH(created_at) 
                ORDER BY created_at ASC";
$chart_res = $conn->query($chart_query);

if ($chart_res && $chart_res->num_rows > 0) {
    $months = [];
    $monthly_data = [];
    while($row = $chart_res->fetch_assoc()) {
        $months[] = date("M", mktime(0, 0, 0, $row['month_num'], 10));
        $monthly_data[] = $row['total'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Overview</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f2f5; margin: 0; padding: 24px; }
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
            border-bottom: 4px solid transparent;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .chart-container {
            background: white;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <div class="max-w-7xl mx-auto">
        <div class="mb-10 flex justify-between items-end">
            <div>
                <h1 class="text-4xl font-extrabold text-[#001a0d]">System <span class="text-[#006837]">Analytics</span></h1>
                <p class="text-gray-500 mt-1">Welcome back, Admin. Here is your business overview.</p>
            </div>
            <div class="w-12 h-12 bg-[#006837] rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg">EP</div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="stat-card border-b-[#006837]">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-green-50 text-[#006837] rounded-lg flex items-center justify-center text-xl">
                        <i class="fa-solid fa-helmet-safety"></i>
                    </div>
                </div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Total Services</p>
                <h3 class="text-3xl font-black text-gray-800 mt-1"><?php echo $serv_count; ?></h3>
            </div>

            <div class="stat-card border-b-[#F7931E]">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-orange-50 text-[#F7931E] rounded-lg flex items-center justify-center text-xl">
                        <i class="fa-solid fa-camera-retro"></i>
                    </div>
                </div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Gallery Assets</p>
                <h3 class="text-3xl font-black text-gray-800 mt-1"><?php echo $gall_count; ?></h3>
            </div>

            <div class="stat-card border-b-[#FFD700]">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-yellow-50 text-[#d4af37] rounded-lg flex items-center justify-center text-xl">
                        <i class="fa-solid fa-envelope-open-text"></i>
                    </div>
                </div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Total Inquiries</p>
                <h3 class="text-3xl font-black text-gray-800 mt-1"><?php echo $inq_count; ?></h3>
            </div>

            <div class="stat-card border-b-black">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-gray-50 text-gray-800 rounded-lg flex items-center justify-center text-xl">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                </div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">System Status</p>
                <h3 class="text-2xl font-black text-emerald-500 mt-1 uppercase">Secure</h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="chart-container lg:col-span-2">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-chart-column text-[#006837]"></i> Lead Generation Trend
                </h3>
                <canvas id="leadsChart" height="250"></canvas>
            </div>

            <div class="chart-container">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-chart-pie text-[#F7931E]"></i> Business Portfolio
                </h3>
                <canvas id="portfolioChart"></canvas>
                <div class="mt-8 space-y-3">
                    <div class="flex justify-between text-xs font-bold"><span class="text-gray-500">Industrial</span><span class="text-[#006837]">65%</span></div>
                    <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden"><div class="bg-[#006837] h-full" style="width: 65%"></div></div>
                    <div class="flex justify-between text-xs font-bold"><span class="text-gray-500">Real Estate</span><span class="text-[#F7931E]">35%</span></div>
                    <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden"><div class="bg-[#F7931E] h-full" style="width: 35%"></div></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Leads Trend Bar Chart
        const leadsCtx = document.getElementById('leadsChart').getContext('2d');
        new Chart(leadsCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($months); ?>,
                datasets: [{
                    label: 'New Leads',
                    data: <?php echo json_encode($monthly_data); ?>,
                    backgroundColor: '#006837',
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Portfolio Doughnut Chart
        const portCtx = document.getElementById('portfolioChart').getContext('2d');
        new Chart(portCtx, {
            type: 'doughnut',
            data: {
                labels: ['Industrial', 'Real Estate', 'Other'],
                datasets: [{
                    data: [65, 35, 10],
                    backgroundColor: ['#006837', '#F7931E', '#FFD700'],
                    borderWidth: 0,
                    cutout: '75%'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } }
            }
        });
    </script>
</body>
</html>