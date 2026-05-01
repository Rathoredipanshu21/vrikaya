<?php
include '../config/db.php';
$parent_id = $_GET['parent_id'];
$query = mysqli_query($conn, "SELECT * FROM order_items WHERE order_parent_id = '$parent_id'");
$items = [];
while($row = mysqli_fetch_assoc($query)) {
    $items[] = $row;
}
echo json_encode($items);
?>