<?php
$page_title = "Manage Users";
include '../includes/header.php';
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle Block/Unblock User
if (isset($_GET['block'])) {
    $user_id = $_GET['block'];
    $stmt = $pdo->prepare("UPDATE users SET is_blocked = 1 WHERE id = ?");
    $stmt->execute([$user_id]);
    header('Location: users.php?msg=blocked');
    exit();
}

if (isset($_GET['unblock'])) {
    $user_id = $_GET['unblock'];
    $stmt = $pdo->prepare("UPDATE users SET is_blocked = 0 WHERE id = ?");
    $stmt->execute([$user_id]);
    header('Location: users.php?msg=unblocked');
    exit();
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    header('Location: users.php?msg=deleted');
    exit();
}

// Get all users
$stmt = $pdo->query("SELECT id, username, email, full_name, is_blocked, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Summer Shop Admin</title>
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
        
        .users-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-blocked {
            background: #f8d7da;
            color: #721c24;
        }
        
        .btn-action {
            padding: 5px 10px;
            margin: 0 3px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.85rem;
            display: inline-block;
        }
        
        .btn-block {
            background: #ffc107;
            color: #333;
        }
        
        .btn-unblock {
            background: #28a745;
            color: white;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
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
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1><i class="fas fa-users"></i> User Management</h1>
            <p>Manage registered users, block/unblock accounts</p>
        </div>
        
        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success">
                <?php 
                    if($_GET['msg'] == 'blocked') echo "User has been blocked successfully!";
                    if($_GET['msg'] == 'unblocked') echo "User has been unblocked successfully!";
                    if($_GET['msg'] == 'deleted') echo "User has been deleted successfully!";
                ?>
            </div>
        <?php endif; ?>
        
        <div class="users-table">
            <h2 style="padding: 20px; margin: 0;"><i class="fas fa-list"></i> All Registered Users</h2>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Registered Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                                <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $user['is_blocked'] ? 'blocked' : 'active'; ?>">
                                        <?php echo $user['is_blocked'] ? 'Blocked' : 'Active'; ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <?php if($user['is_blocked']): ?>
                                        <a href="users.php?unblock=<?php echo $user['id']; ?>" class="btn-action btn-unblock" onclick="return confirm('Unblock this user?')">
                                            <i class="fas fa-check-circle"></i> Unblock
                                        </a>
                                    <?php else: ?>
                                        <a href="users.php?block=<?php echo $user['id']; ?>" class="btn-action btn-block" onclick="return confirm('Block this user?')">
                                            <i class="fas fa-ban"></i> Block
                                        </a>
                                    <?php endif; ?>
                                    <a href="users.php?delete=<?php echo $user['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Delete this user permanently?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>