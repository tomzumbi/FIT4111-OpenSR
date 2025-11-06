<?php
require_once 'db_connection.php';
function getOders($userId)
{
    $conn = getDbConnection();
    $sql = "
        SELECT 
            o.id AS order_id,
            o.car_id,
            o.order_date,
            o.total_price,
            o.status,
            c.name AS car_name,
            c.brand,
            c.color,
            c.price AS car_price,
            c.img
        FROM orders o
        JOIN cars c ON o.car_id = c.id
        WHERE o.user_id = $userId
        ORDER BY o.order_date DESC
    ";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $orders = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }

    mysqli_stmt_close($stmt);
    return $orders;
}

