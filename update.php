<?php
include "conn.php";

$data = json_decode(file_get_contents("php://input"), true);

$sql = "UPDATE [user] SET FirstName=?, LastName=?, Email=?, PasswordHash=?, Role=?, Department=?, IsActive=?, 
    ProfileImageUrl=?, LastSeenDate=?, createDate=?, updateDate=? WHERE ID = ?";
$params = [
  $data["FirstName"],
  $data["LastName"],
  $data["Email"],
  $data["Password"],
  $data["Role"],
  $data["Department"],
  $data["isActive"],
  $data["profile"],
  $data["lastSeen"],
  $data["createDate"],
  $data["UpdateDate"],
  $data["ID"],

];

$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt) {
    echo json_encode(["message" => "Customer updated successfully"]);
} else {
    echo json_encode(["error" => "Update failed", "details" => sqlsrv_errors()]);
}
?>
