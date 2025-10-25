<?php
include 'db_connect.php';

$data=json_decode(file_get_contents("php://input"), true);
if(!$data){http_response_code(400); echo "Invalid data."; exit;}

$delivery_date=$conn->real_escape_string($data['date']);
$delivery_time=$conn->real_escape_string($data['time']);
$location=$conn->real_escape_string($data['location']);
$total=0;
foreach($data['cart'] as $item) $total+=$item['price']*$item['qty'];

$conn->query("INSERT INTO orders (delivery_date, delivery_time, notes, total) VALUES ('$delivery_date','$delivery_time','','$total')");
$orderId=$conn->insert_id;

foreach($data['cart'] as $item){
  $name=$conn->real_escape_string($item['name']);
  $price=$item['price'];
  $qty=$item['qty'];
  $conn->query("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES ($orderId,'$name',$qty,$price)");
}

echo "✅ Order placed successfully! Total: ₹$total";
?>
