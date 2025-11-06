<?php
require_once 'db_connection.php';

function countUsers()
{
    $conn = getDbConnection();
    $sql = "SELECT COUNT(*) AS total FROM users where role = 'customer'";
    $result = $conn->query($sql);

    if ($result) {
        $row = $result->fetch_assoc();
        return $row['total'];
    } else {
        return 0;
    }

    $conn->close();
}

function countCars()
{
    $conn = getDbConnection();
    $sql = "SELECT COUNT(*) AS total FROM cars";
    $result = $conn->query($sql);

    if ($result) {
        $row = $result->fetch_assoc();
        return $row['total'];
    } else {
        return 0;
    }

    $conn->close();
}

function countOrders()
{
    $conn = getDbConnection();
    $sql = "SELECT COUNT(*) AS total FROM orders where status = 'pending'";
    $result = $conn->query($sql);

    if ($result) {
        $row = $result->fetch_assoc();
        return $row['total'];
    } else {
        return 0;
    }

    $conn->close();
}

function getCarsPage($limit, $offset)
{
    $conn = getDbConnection();

    $limit = intval($limit);
    $offset = intval($offset);

    $sql = "SELECT * FROM cars ORDER BY id DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();

    $result = $stmt->get_result();
    $cars = [];

    while ($row = $result->fetch_assoc()) {
        $cars[] = $row;
    }

    $stmt->close();
    $conn->close();

    return $cars;
}
function deleteCar($id)
{
    $conn = getDbConnection();
    $sql = "DELETE FROM cars WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    return true;
}

function addCar($name, $brand, $year, $price, $color, $status, $img, $description, $engine, $transmission)
{
    $conn = getDbConnection();

    $sql = "INSERT INTO cars (name, brand, year, price, color, status, img, description, engine, transmission)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisssssss",
        $name,
        $brand,
        $year,
        $price,
        $color,
        $status,
        $img,
        $description,
        $engine,
        $transmission
    );

    $result = $stmt->execute();
    $stmt->close();
    $conn->close();

    return $result;
}
