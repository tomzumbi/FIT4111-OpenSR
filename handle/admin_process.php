<?php
require_once __DIR__ . '/../functions/admin_function.php';


function handleCountUsers()
{
    return countUsers();
}

function handleCountCars()
{
    return countCars();
}

function handleCountOrders()
{
    return countOrders();
}

function handleUpdateCar($id, $name, $brand, $price, $transmission, $color, $engine, $description)
{

    return updateCar($id, $name, $brand, $price, $transmission, $color, $engine, $description);
}

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    if ($action === 'deleteCar') {
        handleDeleteCar();
    }
}
function handleDeleteCar()
{
    if (!isset($_GET['id'])) {
        die("Thiếu ID xe cần xóa");
    }

    $id = intval($_GET['id']);
    $result = deleteCar($id);

    if ($result) {
        header("Location: ../views/admin/car_list.php?success=Xóa thành công");
    } else {
        header("Location: ../views/admin/car_list.php?error=Xóa thất bại");
    }
    exit();
}

function handleAddCar($name, $brand, $year, $price, $color, $status, $img, $description, $engine, $transmission)
{
    return addCar($name, $brand, $year, $price, $color, $status, $img, $description, $engine, $transmission);
}
