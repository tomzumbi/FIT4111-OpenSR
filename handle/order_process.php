<?php
require_once __DIR__ . '/../functions/orders_function.php';
function handleGetOrders($userId)
{
    return getOders($userId);
}
