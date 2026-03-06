<?php
include '../config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if(!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

switch($action) {
    case 'save':
        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $category = $_POST['category'] ?? '';
        $game = $_POST['game'] ?? '';
        $rarity = $_POST['rarity'] ?? 'Common';
        $stock = $_POST['stock'] ?? 1;
        
        if($id) {
            $conn->query("UPDATE products SET 
                name = '$name', 
                description = '$description', 
                price = $price, 
                category = '$category',
                game = '$game',
                rarity = '$rarity',
                stock = $stock
                WHERE id = $id");
            echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
        } else {
            $conn->query("INSERT INTO products (name, description, price, category, game, rarity, stock) 
                          VALUES ('$name', '$description', $price, '$category', '$game', '$rarity', $stock)");
            echo json_encode(['success' => true, 'message' => 'Product added successfully']);
        }
        break;
        
    case 'get':
        $id = $_GET['id'] ?? 0;
        $product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
        echo json_encode($product);
        break;
        
    case 'delete':
        $id = $_GET['id'] ?? 0;
        $conn->query("DELETE FROM products WHERE id = $id");
        echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
