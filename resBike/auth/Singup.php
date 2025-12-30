<?php
include "../connection.php";



$username = filterreq("username");
$email = filterreq("email");
$password = filterreq("password");

// Check if the email is already registered in the database
$stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
$stmt->execute(array($email)); 
$count = $stmt->rowCount(); 

// If email exists, return "exist" status
if ($count > 0) {
    echo json_encode(array("status" => "exist"));
} else {
    // If email does not exist, insert new user
    $stmt = $conn->prepare("INSERT INTO `users`(`username`, `email`, `password`) VALUES (?,?,?)");
    $stmt->execute(array($username, $email, $password)); 
    $count = $stmt->rowCount(); 

    // Check if the user was successfully inserted
    if ($count > 0) {
        echo json_encode(array("status" => "success"));
    } else {
        echo json_encode(array("status" => "fail"));
    }
}
?>
