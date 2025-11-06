<?php
require_once __DIR__ . '/../functions/user_function.php';

function handleGetUser($username)
{
    return getUserByUsername($username);
}

function handleUpdateUser($username, $full_name, $email, $phonenumber, $address, $gender)
{
    return updateUser($username, $full_name, $email, $phonenumber, $address, $gender);
}