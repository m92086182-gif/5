<?php
session_start();
require_once '../models/User.php';
require_once '../models/Client.php';
require_once '../models/SMSNumber.php';

// التحقق من تسجيل الدخول ونوع المستخدم
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$user = new User();
$client_model = new Client();
$sms_model = new SMSNumber();

// الحصول على إحصائيات
$clients = $client_model->getAll();
$total_clients = count($clients);

// الحصول على إحصائيات SMS (يمكنك تطوير هذا الجزء)
$today_sms = 0;
$week_sms = 0;
$month_sms = 0;

foreach ($clients as $client) {
    // هنا يمكنك جمع إحصائيات SMS لكل عميل
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMS Dashboard - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- مكتبات التصدير -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    
    <!-- مكتبة flatpickr للتاريخ والوقت -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <style>
        /* نفس الأنماط السابقة مع تعديلات بسيطة */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f8ff;
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            background-image: url('https://i.pinimg.com/1200x/dc/c1/02/dcc102eee0921dbc5c77780b649a47d8.jpg');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            overflow-x: hidden;
        }

        /* الباقي من الأنماط السابقة */
        /* ... */
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="logo">
                <h1>SMS <span>Dashboard</span></h1>
                <button class="nav-toggle" type="button">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
            </div>
            
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="#dashboard" class="nav-link active" data-page="dashboard">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#clients" class="nav-link" data-page="clients">
                        <i class="fas fa-users"></i>
                        <span>Clients</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#client-numbers" class="nav-link" data-page="client-numbers">
                        <i class="fas fa-phone-alt"></i>
                        <span>Client Numbers</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#sms-stats" class="nav-link" data-page="sms-stats">
                        <i class="fas fa-chart-bar"></i>
                        <span>SMS Statistics</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#activity-log" class="nav-link" data-page="activity-log">
                        <i class="fas fa-history"></i>
                        <span>Activity Log</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#settings" class="nav-link" data-page="settings">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </li>
                
                <!-- Logout Link -->
                <li class="nav-item">
                    <a href="../logout.php" class="logout-link">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
            
            <!-- Dark Mode Toggle -->
            <div class="theme-toggle">
                <span>Dark Mode</span>
                <div class="toggle-switch"></div>
            </div>
        </aside>
        
        <!-- Mobile Overlay -->
        <div class="mobile-overlay"></div>
        
        <!-- Main Content Area -->
        <main class="main-content">
            <header class="header">
                <div class="page-title">
                    <h2 id="current-page-title">Admin Dashboard</h2>
                    <p style="color: #666; font-size: 0.9rem;">Welcome back, <?php echo $_SESSION['username']; ?></p>
                </div>
                
                <div class="user-info">
                    <div class="user-avatar">AD</div>
                    <div>
                        <h4>Administrator</h4>
                        <p style="color: #666; font-size: 0.9rem;">System Administrator</p>
                    </div>
                </div>
            </header>
            
            <!-- Dashboard Page -->
            <section id="dashboard" class="page-content active">
                <div class="stats-section">
                    <div class="row-fluid">
                        <div class="span4">
                            <div class="stat-block">
                                <ul>
                                    <li class="stat-graph" id="weekly-visit">
                                        <canvas width="29" height="25"></canvas>
                                    </li>
                                    <li class="stat-count">
                                        <span>Total Clients</span>
                                        <span id="total-clients"><?php echo $total_clients; ?></span>
                                    </li>
                                    <li class="stat-percent">
                                        <span><i class="fas fa-arrow-up" style="color: #10b981;"></i></span>
                                        <span class="label-green">+12%</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="span4">
                            <div class="stat-block">
                                <ul>
                                    <li class="stat-graph" id="new-visits">
                                        <canvas width="34" height="25"></canvas>
                                    </li>
                                    <li class="stat-count">
                                        <span>Active Numbers</span>
                                        <span id="active-numbers">0</span>
                                    </li>
                                    <li class="stat-percent">
                                        <span><i class="fas fa-arrow-down" style="color: #ef4444;"></i></span>
                                        <span class="label-red">-5%</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="span4">
                            <div class="stat-block">
                                <ul>
                                    <li class="stat-graph" id="unique-visits">
                                        <canvas width="34" height="25"></canvas>
                                    </li>
                                    <li class="stat-count">
                                        <span>Total SMS Today</span>
                                        <span id="total-sms-today"><?php echo $today_sms; ?></span>
                                    </li>
                                    <li class="stat-percent">
                                        <span><i class="fas fa-arrow-up" style="color: #10b981;"></i></span>
                                        <span class="label-green">+8%</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="widget-block">
                    <div class="widget-head">
                        <h5>Quick Actions</h5>
                    </div>
                    <div class="widget-content">
                        <div class="quick-actions" style="display: flex; gap: 15px; flex-wrap: wrap;">
                            <button class="btn btn-primary" id="add-client-btn">
                                <i class="fas fa-user-plus"></i> Add New Client
                            </button>
                            <button class="btn btn-success" id="add-number-btn">
                                <i class="fas fa-phone-alt"></i> Add SMS Number
                            </button>
                            <button class="btn btn-warning" id="reset-counters-btn">
                                <i class="fas fa-redo"></i> Reset Counters
                            </button>
                            <button class="btn btn-info" id="generate-report-btn">
                                <i class="fas fa-file-export"></i> Generate Report
                            </button>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Clients Management Page -->
            <section id="clients" class="page-content">
                <div class="widget-block">
                    <div class="widget-head">
                        <h5>Manage Clients</h5>
                        <div>
                            <button class="btn btn-mini btn-primary" id="add-new-client-btn">
                                <i class="fas fa-plus-circle"></i> Add New Client
                            </button>
                        </div>
                    </div>
                    <div class="widget-content">
                        <div class="dataTables_wrapper">
                            <!-- ... نفس الجدول السابق ... -->
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- باقي الصفحات -->
            <!-- ... -->
            
        </main>
    </div>

    <!-- Modals -->
    <!-- Add Client Modal -->
    <div id="add-client-modal" class="modal">
        <div class="modal-dialog">
            <form action="process_client.php" method="post" id="add-client-form">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h4 class="modal-title" align="center">Add New Client</h4>
                    <button type="button" class="modal-close">&times;</button>
                </div>
                <div class="modal-body">
                    <!-- نفس حقول العميل السابقة -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-grey modal-close">Close</button>
                    <input type="submit" class="btn btn-primary" value="Add Client">
                </div>
            </form>
        </div>
    </div>

    <!-- Add SMS Number Modal -->
    <div id="add-number-modal" class="modal">
        <div class="modal-dialog">
            <form action="process_number.php" method="post" id="add-number-form">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h4 class="modal-title" align="center">Add SMS Number</h4>
                    <button type="button" class="modal-close">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row-fluid">
                        <div class="span6">
                            <div class="form-group">
                                <label class="control-label">Select Client</label>
                                <select class="form-control" name="client_id" required>
                                    <option value="">Select Client</option>
                                    <?php foreach($clients as $client): ?>
                                    <option value="<?php echo $client['id']; ?>">
                                        <?php echo htmlspecialchars($client['full_name'] . ' (' . $client['company_name'] . ')'); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Number Prefix</label>
                                <input class="form-control" type="text" name="prefix" placeholder="+1" required>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Number</label>
                                <input class="form-control" type="text" name="number" placeholder="555-1234" required>
                            </div>
                        </div>
                        <div class="span6">
                            <div class="form-group">
                                <label class="control-label">Range Type</label>
                                <select class="form-control" name="range_type" required>
                                    <option value="">Select Range</option>
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="yearly">Yearly</option>
                                    <option value="usa">USA</option>
                                    <option value="uk">UK</option>
                                    <option value="canada">Canada</option>
                                    <option value="australia">Australia</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="control-label">My Payterm</label>
                                <input class="form-control" type="number" step="0.01" name="my_payterm" placeholder="0.00" required>
                            </div>
                            <div class="form-group">
                                <label class="control-label">My Payout</label>
                                <input class="form-control" type="number" step="0.01" name="my_payout" placeholder="0.00" required>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Limits</label>
                                <input class="form-control" type="text" name="limits" placeholder="1000/day">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-grey modal-close">Close</button>
                    <input type="submit" class="btn btn-primary" value="Add Number">
                </div>
            </form>
        </div>
    </div>

    <!-- Reset Counters Modal -->
    <div id="reset-counters-modal" class="modal">
        <div class="modal-dialog">
            <form action="process_reset.php" method="post" id="reset-counters-form">
                <div class="modal-header">
                    <h4 class="modal-title" align="center">Reset SMS Counters</h4>
                    <button type="button" class="modal-close">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="control-label">Select Client</label>
                        <select class="form-control" name="client_id" id="reset-client-select" required>
                            <option value="">Select Client</option>
                            <option value="all">All Clients</option>
                            <?php foreach($clients as $client): ?>
                            <option value="<?php echo $client['id']; ?>">
                                <?php echo htmlspecialchars($client['full_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Counters to Reset</label>
                        <div class="checkbox-group">
                            <label><input type="checkbox" name="reset_today" value="1" checked> Today SMS</label>
                            <label><input type="checkbox" name="reset_week" value="1"> Last 7 Day SMS</label>
                            <label><input type="checkbox" name="reset_month" value="1"> Last 30 Day SMS</label>
                        </div>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Warning:</strong> This action cannot be undone. All selected counters will be reset to zero.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-grey modal-close">Close</button>
                    <button type="submit" class="btn btn-danger">Reset Counters</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Activity Log Page -->
    <section id="activity-log" class="page-content">
        <div class="widget-block">
            <div class="widget-head">
                <h5>User Activity Log</h5>
                <form class="filter-form" method="get">
                    <input type="date" name="date" class="form-control" style="width: auto;">
                    <button class="btn btn-primary" type="submit">Filter</button>
                </form>
            </div>
            <div class="widget-content">
                <table class="dataTable" id="activity-table">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>User</th>
                            <th>Activity</th>
                            <th>Description</th>
                            <th>Client</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // جلب سجل النشاطات
                        $activity_query = "SELECT a.*, u.username, c.full_name as client_name 
                                         FROM user_activity a 
                                         JOIN users u ON a.user_id = u.id 
                                         LEFT JOIN clients c ON a.client_id = c.id 
                                         ORDER BY a.created_at DESC 
                                         LIMIT 50";
                        // تنفيذ الاستعلام وعرض النتائج
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script>
        // JavaScript للتعامل مع النظام
        document.addEventListener('DOMContentLoaded', function() {
            // تهيئة النظام
            initSystem();
            
            // أحداث الأزرار
            document.getElementById('add-client-btn').addEventListener('click', function() {
                openModal(document.getElementById('add-client-modal'));
            });
            
            document.getElementById('add-number-btn').addEventListener('click', function() {
                openModal(document.getElementById('add-number-modal'));
            });
            
            document.getElementById('reset-counters-btn').addEventListener('click', function() {
                openModal(document.getElementById('reset-counters-modal'));
            });
            
            // دالة تصفير العدادات
            function resetCounters(clientId, counters) {
                showLoading();
                
                fetch('ajax/reset_counters.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        client_id: clientId,
                        counters: counters
                    })
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        showToast('Counters reset successfully!', 'success');
                        // تحديث الإحصائيات
                        updateStats();
                    } else {
                        showToast('Error resetting counters: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showToast('Network error: ' + error.message, 'error');
                });
            }
            
            // دالة تحديث الإحصائيات
            function updateStats() {
                fetch('ajax/get_stats.php')
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('today-sms').textContent = data.today_sms;
                        document.getElementById('week-sms').textContent = data.week_sms;
                        document.getElementById('month-sms').textContent = data.month_sms;
                    });
            }
            
            // تحديث الإحصائيات كل دقيقة
            setInterval(updateStats, 60000);
        });
    </script>
</body>
</html>