<?php
include 'db_connect.php';
ini_set('display_errors',1); error_reporting(E_ALL);

$data = json_decode(file_get_contents("php://input"), true);
if(!$data){ http_response_code(400); echo "Invalid data received!"; exit; }

// 1️⃣ Insert customer
$name = $conn->real_escape_string($data['name']);
$contact = $conn->real_escape_string($data['contact']);

$sql_cust = "INSERT INTO customers (name, contact, created_at) VALUES ('$name','$contact', NOW())";
if($conn->query($sql_cust)===TRUE){
    $customer_id = $conn->insert_id;
} else { echo "❌ Error inserting customer: ".$conn->error; exit; }

// 2️⃣ Insert order
$notes = $conn->real_escape_string($data['notes']);
$custom = $conn->real_escape_string($data['custom']);
$date = $conn->real_escape_string($data['date']);
$time = $conn->real_escape_string($data['time']);
$location = $conn->real_escape_string($data['location']);

$total = 0;
foreach($data['cart'] as $item){ $total += $item['price']*$item['qty']; }

$sql_order = "INSERT INTO orders (customer_id, delivery_date, delivery_time, notes, total, created_at)
VALUES ($customer_id,'$date','$time','$notes',$total,NOW())";

if($conn->query($sql_order)===TRUE){
    $order_id = $conn->insert_id;
} else { echo "❌ Error inserting order: ".$conn->error; exit; }

// 3️⃣ Insert order items
foreach($data['cart'] as $item){
    $menu_id = $item['id'];
    $qty = $item['qty'];
    $price = $item['price'];

    $sql_item = "INSERT INTO order_items (order_id, menu_item_id, quantity, price)
    VALUES ($order_id, $menu_id, $qty, $price)";
    if(!$conn->query($sql_item)){
        echo "❌ Error inserting order item: ".$conn->error; exit;
    }
}

echo "✅ Order placed successfully! Total: ₹$total";
?>
