<?php
require_once __DIR__ . '/../config/db.php';

// Check if $conn exists and is connected
if (!isset($conn) || !$conn) {
    die("Database connection error: Please check your config/db.php file.");
}

if (!isset($categories)) {
    $result = mysqli_query($conn, "SELECT * FROM categories");
    
    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }
    
    $categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Himalayan Clothing</title>
</head>
<body>
    <header class="site-header">
        <nav class="nav bar">
            <a href="/project/Himalayan-clothing/index.php" class="logo">Himalayan Clothing</a>
            <ul>
                <li><a href="/project/Himalayan-clothing/index.php">Home</a></li>
                <li><a href="/project/Himalayan-clothing/all_products.php">All Products</a></li>
            
            <?php foreach($categories as $categorie): ?>
                <li>
                    <a href="/project/Himalayan-clothing/categories.php?id=<?= $categorie['id'] ?>">
                        <?= htmlspecialchars($categorie['NAME']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
            </ul>
        </nav>
    </header>