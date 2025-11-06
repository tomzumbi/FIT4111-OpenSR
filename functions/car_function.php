<?php
require_once 'db_connection.php';

function getAllCars()
{
    $conn = getDbConnection();
    $sql = "SELECT * FROM cars";
    $result = mysqli_query($conn, $sql);
    $cars = [];

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $cars[] = $row;
        }
    }

    mysqli_close($conn);
    return $cars;
}

function getCarsByPage($limit, $offset)
{
    $conn = getDbConnection();
    $limit = intval($limit);
    $offset = intval($offset);

    $sql = "SELECT * FROM cars LIMIT $limit OFFSET $offset";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Lỗi truy vấn SQL: " . mysqli_error($conn));
    }

    $cars = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $cars[] = $row;
    }

    mysqli_close($conn);
    return $cars;
}

function getTotalCars()
{
    $conn = getDbConnection();
    $sql = "SELECT COUNT(*) AS total FROM cars";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Lỗi truy vấn SQL: " . mysqli_error($conn));
    }

    $row = mysqli_fetch_assoc($result);
    mysqli_close($conn);

    return $row['total'] ?? 0;
}

function getCarById($id)
{
    $conn = getDbConnection();
    $stmt = mysqli_prepare($conn, "SELECT * FROM cars WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        die("Lỗi truy vấn SQL: " . mysqli_error($conn));
    }

    $row = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    return $row;
}
function getAllBrand()
{
    $conn = getDbConnection();
    if (!$conn) {
        die("Không thể kết nối cơ sở dữ liệu");
    }

    $sql = "
        SELECT DISTINCT brand
        FROM cars
        WHERE brand IS NOT NULL
        ORDER BY brand ASC
    ";

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        die("Lỗi chuẩn bị truy vấn: " . mysqli_error($conn));
    }

    // Thực thi truy vấn
    mysqli_stmt_execute($stmt);

    // Lấy kết quả
    $result = mysqli_stmt_get_result($stmt);
    if (!$result) {
        die("Lỗi truy vấn SQL: " . mysqli_error($conn));
    }

    $brands = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $brands[] = [
            'brand' => $row['brand']
        ];
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    return $brands;
}


function orderCar($user_id, $car_id, $total_price, $status = 'pending')
{
    $conn = getDbConnection();
    $sql = "INSERT INTO orders (user_id, car_id, order_date, total_price, status)
            VALUES (?, ?, NOW(), ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "iids", $user_id, $car_id, $total_price, $status);
        $success = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        return $success;
    }

    mysqli_close($conn);
    return false;
}

function updateCar($id, $name, $brand, $price, $transmission, $color, $engine, $description)
{
    $conn = getDbConnection();

    $sql = "UPDATE cars 
            SET name = ?, brand = ?, price = ?, transmission = ?, color = ?, engine = ?, description = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Lỗi prepare SQL: " . $conn->error);
    }

    $stmt->bind_param("ssdssssi", $name, $brand, $price, $transmission, $color, $engine, $description, $id);

    $success = $stmt->execute();
    if (!$success) {
        die("Lỗi khi cập nhật xe: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();

    return $success;
}


