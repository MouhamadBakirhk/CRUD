<?php
include "conn.php";

$data = json_decode(file_get_contents("php://input"), true);

$sql = "DELETE FROM [user] WHERE ID = ?";
$params = [$data["ID"]];

$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt) {
    echo json_encode(["message" => "Customer deleted successfully"]);
} else {
    echo json_encode(["error" => "Deletion failed", "details" => sqlsrv_errors()]);
}
?>
