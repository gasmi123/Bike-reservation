<?php
include "../connection.php";


$stmt = $conn->prepare(" SELECT `bikeId`, `longitude`, `latitude`, `status`
                         FROM `bikes`
                         WHERE `status` = 'under_maintenance';
                        ");
$stmt ->execute(array()); 
$data = $stmt->FetchAll(PDO::FETCH_ASSOC);                        
$count = $stmt->rowCount(); 
if($count > 0 ){
     echo json_encode(array("status"=>"success", "data"=>$data ));
}else{
     echo json_encode(array("status"=>"fail"));
}

?>