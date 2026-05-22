<?php
$page_title = "Dashboard";
include 'includes/header.php';
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

// Calculate statistics
$total_orders = count($orders);
$total_spent = array_sum(array_column($orders, 'total_amount'));
$pending_orders = count(array_filter($orders, function($order) {
    return $order['status'] == 'pending';
}));
?>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1><i class="fas fa-tachometer-alt"></i> Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
        <p>Here's your order summary</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <i class="fas fa-shopping-bag"></i>
            <h3><?php echo $total_orders; ?></h3>
            <p>Total Orders</p>
        </div>
        
        <div class="stat-card">
            <i class="fas fa-dollar-sign"></i>
            <h3>$<?php echo number_format($total_spent, 2); ?></h3>
            <p>Total Spent</p>
        </div>
        
        <div class="stat-card">
            <i class="fas fa-clock"></i>
            <h3><?php echo $pending_orders; ?></h3>
            <p>Pending Orders</p>
        </div>
        
        <div class="stat-card">
            <i class="fas fa-user"></i>
            <h3><?php echo htmlspecialchars($_SESSION['username']); ?></h3>
            <p>Member since</p>
        </div>
    </div>
    
    <div class="orders-table">
        <h2><i class="fas fa-list"></i> Your Recent Orders</h2>
        
        <?php if(count($orders) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                            <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                            <td><?php echo $order['quantity']; ?></td>
                            <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <span class="status status-<?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="padding: 20px; text-align: center; color: #666;">No orders found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>