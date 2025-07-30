<?php
include "conn.php"; 

$data = json_decode(file_get_contents("php://input"), true);

if ($data === null) {
    echo json_encode(["error" => "Invalid or missing JSON input"]);
    exit;
}

$FirstName       = $data["FirstName"] ?? null;
$LastName        = $data["LastName"] ?? null;
$Email           = $data["Email"] ?? null;
$PasswordHash    = password_hash($data["Password"] ?? "", PASSWORD_DEFAULT);
$Role            = $data["Role"] ?? null;
$Department      = $data["Department"] ?? null;
$IsActive        = $data["isActive"] ?? 1;
$ProfileImageUrl = $data["profile"] ?? null;
$LastSeenDate    = $data["lastSeen"] ?? null;
$createDate      = $data["createDate"] ?? date("Y-m-d H:i:s");
$updateDate      = $data["UpdateDate"] ?? date("Y-m-d H:i:s");

$sql = "INSERT INTO [user] 
    (FirstName, LastName, Email, PasswordHash, Role, Department, IsActive, 
    ProfileImageUrl, LastSeenDate, createDate, updateDate)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$params = [$FirstName, $LastName, $Email, $PasswordHash, $Role, $Department, $IsActive,
           $ProfileImageUrl, $LastSeenDate, $createDate, $updateDate];

$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt) {
    echo json_encode(["message" => "User inserted successfully"]);
} else {
    echo json_encode(["error" => "Insert failed", "details" => sqlsrv_errors()]);
}
?>
