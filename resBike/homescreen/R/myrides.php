<?php
include "../../connection.php";
$userid = filterreq("userid");  


$stmt = $conn->prepare("SELECT * 
                        FROM `rides` 
                        WHERE `userid` = :userid"); 

$stmt->bindParam(':userid', $userid);

$stmt->execute(); 

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);  

$count = $stmt->rowCount(); 

if ($count > 0) {
    echo json_encode(array("status" => "success", "data" => $data));
} else {
    echo json_encode(array("status" => "fail"));
}
?>
