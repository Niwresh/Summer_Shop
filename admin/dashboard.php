<?php
$page_title = "Admin Dashboard";
// Fix paths - go up one level to reach includes folder
include '../includes/header.php';
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Get statistics from database
$stats = [];

// Total users count
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$stats['total_users'] = $stmt->fetch()['total'];

// Total orders count
$stmt = $pdo->query("SELECT COUNT(*) as total FROM orders");
$stats['total_orders'] = $stmt->fetch()['total'];

// Total revenue
$stmt = $pdo->query("SELECT SUM(total_amount) as total FROM orders");
$stats['total_revenue'] = $stmt->fetch()['total'] ?? 0;

// Orders by status
$stmt = $pdo->query("SELECT status, COUNT(*) as count FROM orders GROUP BY status");
$orders_by_status = $stmt->fetchAll();

// Get recent orders
$stmt = $pdo->query("SELECT o.*, u.username, u.full_name 
                     FROM orders o 
                     JOIN users u ON o.user_id = u.id 
                     ORDER BY o.order_date DESC 
                     LIMIT 10");
$recent_orders = $stmt->fetchAll();

// Get all users
$stmt = $pdo->query("SELECT id, username, email, full_name, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Summer Shop</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 100px auto 40px;
            padding: 20px;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            color: #667eea;
        }
        
        .stat-card h3 {
            font-size: 2rem;
            margin: 10px 0;
        }
        
        .section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .section h2 {
            margin-bottom: 20px;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #cce5ff; color: #004085; }
        .status-shipped { background: #d4edda; color: #155724; }
        .status-delivered { background: #d1ecf1; color: #0c5460; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        
        .btn-action {
            padding: 5px 10px;
            margin: 0 3px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.85rem;
        }
        
        .btn-edit {
            background: #4CAF50;
            color: white;
        }
        
        .btn-delete {
            background: #f44336;
            color: white;
        }
        
        .nav-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .tab {
            padding: 10px 20px;
            cursor: pointer;
            border: none;
            background: none;
            font-size: 1rem;
        }
        
        .tab.active {
            color: #667eea;
            border-bottom: 2px solid #667eea;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1><i class="fas fa-crown"></i> Admin Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</p>
            <p style="margin-top: 10px;">Manage your Summer Shop efficiently</p>
            <!-- Add Navigation Menu -->
<div style="background: white; border-radius: 10px; margin-bottom: 20px; padding: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <div style="display: flex; gap: 15px; justify-content: center;">
        <a href="dashboard.php" style="padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px;">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="products.php" style="padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;">
            <i class="fas fa-box"></i> Products
        </a>
        <a href="users.php" style="padding: 10px 20px; background: #17a2b8; color: white; text-decoration: none; border-radius: 5px;">
            <i class="fas fa-users"></i> Users
        </a>
        <a href="../logout.php" style="padding: 10px 20px; background: #dc3545; color: white; text-decoration: none; border-radius: 5px;">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3><?php echo $stats['total_users']; ?></h3>
                <p>Total Users</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-shopping-cart"></i>
                <h3><?php echo $stats['total_orders']; ?></h3>
                <p>Total Orders</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-dollar-sign"></i>
                <h3>$<?php echo number_format($stats['total_revenue'], 2); ?></h3>
                <p>Total Revenue</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-chart-line"></i>
                <h3><?php 
                    $completed = array_filter($orders_by_status, function($item) {
                        return $item['status'] == 'delivered';
                    });
                    $completed_count = count($completed) > 0 ? array_values($completed)[0]['count'] : 0;
                    $completion_rate = $stats['total_orders'] > 0 ? round(($completed_count / $stats['total_orders']) * 100) : 0;
                    echo $completion_rate . '%';
                ?></h3>
                <p>Completion Rate</p>
            </div>
        </div>
        
        <!-- Tabs Navigation -->
        <div class="section">
            <div class="nav-tabs">
                <button class="tab active" onclick="showTab('orders')">Recent Orders</button>
                <button class="tab" onclick="showTab('users')">All Users</button>
                <button class="tab" onclick="showTab('analytics')">Analytics</button>
            </div>
            
            <!-- Recent Orders Tab -->
            <div id="orders-tab" class="tab-content active">
                <h2><i class="fas fa-clock"></i> Recent Orders</h2>
                <?php if(count($recent_orders) > 0): ?>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_orders as $order): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                        <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                                        <td><?php echo $order['quantity']; ?></td>
                                        <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                        <td>
                                            <button class="btn-action btn-edit" onclick="editOrder(<?php echo $order['id']; ?>)">Edit</button>
                                            <button class="btn-action btn-delete" onclick="deleteOrder(<?php echo $order['id']; ?>)">Delete</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No orders found.</p>
                <?php endif; ?>
            </div>
            
            <!-- Users Tab -->
            <div id="users-tab" class="tab-content">
                <h2><i class="fas fa-users"></i> Registered Users</h2>
                <?php if(count($users) > 0): ?>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Registered Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($users as $user): ?>
                                    <tr>
                                        <td><?php echo $user['id']; ?></td>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <button class="btn-action btn-delete" onclick="deleteUser(<?php echo $user['id']; ?>)">Delete</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No users found.</p>
                <?php endif; ?>
            </div>
            
            <!-- Analytics Tab -->
            <div id="analytics-tab" class="tab-content">
                <h2><i class="fas fa-chart-bar"></i> Order Analytics</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                    <div>
                        <h3>Orders by Status</h3>
                        <?php foreach($orders_by_status as $status_data): ?>
                            <?php 
                                $percentage = $stats['total_orders'] > 0 ? 
                                    round(($status_data['count'] / $stats['total_orders']) * 100) : 0;
                            ?>
                            <div style="margin: 10px 0;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                    <span><?php echo ucfirst($status_data['status']); ?></span>
                                    <span><?php echo $status_data['count']; ?> orders (<?php echo $percentage; ?>%)</span>
                                </div>
                                <div style="background: #e0e0e0; height: 10px; border-radius: 5px; overflow: hidden;">
                                    <div style="background: #667eea; width: <?php echo $percentage; ?>%; height: 100%;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div>
                        <h3>Quick Stats</h3>
                        <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                            <p><strong>Average Order Value:</strong> $<?php echo $stats['total_orders'] > 0 ? number_format($stats['total_revenue'] / $stats['total_orders'], 2) : '0.00'; ?></p>
                            <p><strong>Pending Orders:</strong> <?php 
                                $pending = array_filter($orders_by_status, function($item) {
                                    return $item['status'] == 'pending';
                                });
                                $pending_count = count($pending) > 0 ? array_values($pending)[0]['count'] : 0;
                                echo $pending_count;
                            ?></p>
                            <p><strong>Processing Orders:</strong> <?php 
                                $processing = array_filter($orders_by_status, function($item) {
                                    return $item['status'] == 'processing';
                                });
                                $processing_count = count($processing) > 0 ? array_values($processing)[0]['count'] : 0;
                                echo $processing_count;
                            ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.getElementById('orders-tab').classList.remove('active');
            document.getElementById('users-tab').classList.remove('active');
            document.getElementById('analytics-tab').classList.remove('active');
            
            // Remove active class from all tabs
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => tab.classList.remove('active'));
            
            // Show selected tab
            document.getElementById(tabName + '-tab').classList.add('active');
            event.target.classList.add('active');
        }
        
        function editOrder(orderId) {
            alert('Edit functionality for order #' + orderId + ' will be implemented soon!');
        }
        
        function deleteOrder(orderId) {
            if(confirm('Are you sure you want to delete this order?')) {
                alert('Delete functionality for order #' + orderId + ' will be implemented soon!');
            }
        }
        
        function deleteUser(userId) {
            if(confirm('Are you sure you want to delete this user?')) {
                alert('Delete functionality for user #' + userId + ' will be implemented soon!');
            }
        }
    </script>
</body>
</html>