<?php
require_once __DIR__ . '/../functions/car_function.php';

function handleGetAllCars()
{
    return getAllCars();
}

function handleGetCarsByPage($limit, $offset)
{
    return getCarsByPage($limit, $offset);
}

function handleGetCarById($id)
{
    return getCarById($id);
}

function handleGetTotalCars()
{
    return getTotalCars();
}

function getAllBrands()
{
    return getAllBrand();
}

function handleOrderCar()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_now'])) {
        $user_id = $_SESSION['user_id'];
        $car_id = $_POST['car_id'];
        $total_price = $_POST['price'];
        $status = 'pending';

        if (orderCar($user_id, $car_id, $total_price, $status)) {
            return true;
        } else {
            return false;
        }
    }
}

