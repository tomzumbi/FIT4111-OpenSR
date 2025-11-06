<?php
require_once 'db_connection.php';
function getUserByUsername($username)
{
    $conn = getDbConnection();
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Lỗi truy vấn SQL: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $stmt->close();
    $conn->close();

    return $user;

}

function upDateUser($username, $full_name, $email, $phonenumber, $address, $gender)
{
    $conn = getDbConnection();

    $sql = "UPDATE users 
            SET full_name = ?, 
                email = ?, 
                phonenumber = ?, 
                address = ?, 
                gender = ?
            WHERE username = ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Lỗi truy vấn SQL: " . $conn->error);
    }

    // Gán giá trị cho các tham số
    $stmt->bind_param("ssssss", $full_name, $email, $phonenumber, $address, $gender, $username);

    $success = $stmt->execute();

    $stmt->close();
    $conn->close();

    return $success;
}