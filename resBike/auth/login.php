<?php
include "../connection.php";
$email = filterreq("email");
$password = filterreq("password");

$stmt = $conn->prepare("SELECT * FROM `users` WHERE email= ? AND password= ? ");
$stmt ->execute(array($email, $password)); 
$data = $stmt->Fetch(PDO::FETCH_ASSOC);
$count = $stmt->rowCount(); 
if($count > 0){
    echo json_encode(array("status" => "success","data"=>$data));
}else{
    echo json_encode(array("status" => "fail"));
}
?>