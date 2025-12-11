<?php
require_once 'config.php';

header('Content-Type: application/json');

// Must be logged in for cart operations
if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

$user_id = intval($_SESSION['user_id']);
$action = isset($_GET['action']) ? sanitize($_GET['action']) : sanitize($_POST['action'] ?? '');

switch ($action) {
    case 'add_to_cart':
        $item_id = isset($_POST['item_id']) ? intval($_POST['item_id']) : 0;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        
        if ($quantity < 1) $quantity = 1;
        
        // Check if item already in cart
        $check_sql = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND menu_item_id = $item_id";
        $check_result = execute_query($check_sql);
        
        if ($check_result && $check_result->num_rows > 0) {
            // Update quantity
            $cart = $check_result->fetch_assoc();
            $new_quantity = $cart['quantity'] + $quantity;
            $cart_id = $cart['id'];
            $update_sql = "UPDATE cart SET quantity = $new_quantity WHERE id = $cart_id";
            $success = execute_query($update_sql) ? true : false;
        } else {
            // Add new item to cart
            $insert_sql = "INSERT INTO cart (user_id, menu_item_id, quantity) VALUES ($user_id, $item_id, $quantity)";
            $success = execute_query($insert_sql) ? true : false;
        }
        
        echo json_encode(['success' => $success]);
        break;

    case 'remove_from_cart':
        $cart_id = isset($_POST['cart_id']) ? intval($_POST['cart_id']) : 0;
        
        $delete_sql = "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id";
        $success = execute_query($delete_sql) ? true : false;
        
        echo json_encode(['success' => $success]);
        break;

    case 'update_quantity':
        $cart_id = isset($_POST['cart_id']) ? intval($_POST['cart_id']) : 0;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        
        if ($quantity < 1) {
            // Delete if quantity is 0 or less
            $delete_sql = "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id";
            $success = execute_query($delete_sql) ? true : false;
        } else {
            $update_sql = "UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id";
            $success = execute_query($update_sql) ? true : false;
        }
        
        echo json_encode(['success' => $success]);
        break;

    case 'get_count':
        $count_sql = "SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id";
        $count_result = execute_query($count_sql);
        $count = 0;
        if ($count_result) {
            $row = $count_result->fetch_assoc();
            $count = $row['total'] ?? 0;
        }
        echo json_encode(['success' => true, 'count' => intval($count)]);
        break;

    case 'clear_cart':
        $delete_sql = "DELETE FROM cart WHERE user_id = $user_id";
        $success = execute_query($delete_sql) ? true : false;
        echo json_encode(['success' => $success]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
