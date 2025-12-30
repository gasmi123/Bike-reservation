<?php
include "../../connection.php";

// Get data from request
$userid = filterreq("userid");
$bikeid = filterreq("bikeid");
$endtime = filterreq("endtime");
$distensce = filterreq("dis");

// Assign current date and time for starttime if not provided
$startime = date('Y-m-d H:i'); // Get current time in 'YYYY-MM-DD HH:MM' format

// Prepare the SQL query to insert data into the `rides` table
$stmt = $conn->prepare("INSERT INTO `rides` (`userid`, `bikesid`, `starttime`, `endtime`, `distance`) 
                        VALUES (:userid, :bikeid, :starttime, :endtime, :distance)");

// Bind the values to the prepared statement
$stmt->bindParam(':userid', $userid);
$stmt->bindParam(':bikeid', $bikeid);
$stmt->bindParam(':starttime', $startime);
$stmt->bindParam(':endtime', $endtime);
$stmt->bindParam(':distance', $distensce);

// Execute the query to insert ride data
if ($stmt->execute()) {
    // If insert is successful, update bike status to 'in_use'
    $updateStmt = $conn->prepare("UPDATE `bikes` SET `status`='in_use' WHERE `bikeid`=:bikeid");
    $updateStmt->bindParam(':bikeid', $bikeid);
    $updateStmt->execute();

    // Respond with success status
    echo json_encode(array("status" => "success"));
} else {
    // If insert fails, respond with failure status
    echo json_encode(array("status" => "fail"));
}
?>
