<?php
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];
    $category = $_POST['category'];
    $image_url = $_POST['image_url'];
    $status = $_POST['status'];
    
    if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
        // Update existing product
        $product_id = $_POST['product_id'];
        $stmt = $pdo->prepare("UPDATE products SET 
                                name = ?, description = ?, price = ?, 
                                stock_quantity = ?, category = ?, image_url = ?, status = ? 
                                WHERE id = ?");
        $stmt->execute([$name, $description, $price, $stock_quantity, $category, $image_url, $status, $product_id]);
        header('Location: products.php?msg=updated');
    } else {
        // Add new product
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock_quantity, category, image_url, status) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $stock_quantity, $category, $image_url, $status]);
        header('Location: products.php?msg=added');
    }
}
?>